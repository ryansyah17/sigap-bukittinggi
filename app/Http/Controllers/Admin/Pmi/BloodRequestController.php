<?php

namespace App\Http\Controllers\Admin\Pmi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Pmi\ProcessBloodRequestRequest;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\Notification;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BloodRequestController extends Controller
{
    public function __construct(protected FcmService $fcmService) {}

    public function index(Request $request)
    {
        $requests = BloodRequest::with(['user', 'handledBy'])
            ->when($request->status, fn($q) =>
                $q->where('status', $request->status)
            )
            ->when($request->golongan, fn($q) =>
                $q->where('golongan', $request->golongan)
            )
            ->when($request->urgency, fn($q) =>
                $q->where('urgency', $request->urgency)
            )
            ->orderByRaw("FIELD(urgency, 'kritis', 'mendesak', 'normal')")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'menunggu'   => BloodRequest::where('status', 'menunggu')->count(),
            'diproses'   => BloodRequest::where('status', 'diproses')->count(),
            'terpenuhi'  => BloodRequest::where('status', 'terpenuhi')->count(),
        ];

        return view('admin.pmi.blood-requests.index',
            compact('requests', 'stats')
        );
    }

    public function show(int $id)
    {
        $bloodRequest = BloodRequest::with(['user', 'handledBy'])
            ->findOrFail($id);

        $stokTersedia = BloodStock::where('golongan', $bloodRequest->golongan)
            ->where('rhesus', $bloodRequest->rhesus)
            ->first();

        return view('admin.pmi.blood-requests.show',
            compact('bloodRequest', 'stokTersedia')
        );
    }

    public function proses(ProcessBloodRequestRequest $request, int $id)
    {
        $bloodRequest = BloodRequest::findOrFail($id);
        $officer      = Auth::guard('officer')->user();

        DB::transaction(function () use ($bloodRequest, $request, $officer) {

            $bloodRequest->update([
                'status'       => 'diproses',
                'handled_by'   => $officer->id,
                'catatan_pmi'  => $request->catatan_pmi,
            ]);

            // Notifikasi ke user
            Notification::create([
                'recipient_type' => 'user',
                'recipient_id'   => $bloodRequest->user_id,
                'judul'          => '🩸 Permintaan Darah Diproses',
                'pesan'          => "Permintaan darah {$bloodRequest->labelDarah()} untuk "
                    . "{$bloodRequest->nama_pasien} sedang diproses oleh PMI.",
                'tipe'           => 'blood_update',
                'ref_id'         => $bloodRequest->id,
                'ref_type'       => BloodRequest::class,
            ]);

            if ($bloodRequest->user?->fcm_token) {
                $this->fcmService->sendToToken(
                    $bloodRequest->user->fcm_token,
                    '🩸 Permintaan Darah Diproses',
                    "Permintaan darah {$bloodRequest->labelDarah()} sedang diproses PMI.",
                    ['type' => 'blood_update', 'request_id' => (string) $bloodRequest->id]
                );
            }
        });

        return back()->with('success', 'Permintaan darah sedang diproses.');
    }

    public function penuhi(ProcessBloodRequestRequest $request, int $id)
    {
        $bloodRequest = BloodRequest::findOrFail($id);
        $officer      = Auth::guard('officer')->user();

        // Cek stok
        $stock = BloodStock::where('golongan', $bloodRequest->golongan)
            ->where('rhesus', $bloodRequest->rhesus)
            ->first();

        if (!$stock || $stock->jumlah_kantong < $bloodRequest->jumlah_kantong) {
            return back()->with('error',
                "Stok darah {$bloodRequest->labelDarah()} tidak mencukupi. "
                . "Stok tersedia: " . ($stock?->jumlah_kantong ?? 0) . " kantong."
            );
        }

        DB::transaction(function () use ($bloodRequest, $request, $officer, $stock) {

            // Kurangi stok
            $stock->decrement('jumlah_kantong', $bloodRequest->jumlah_kantong);
            $stock->syncStatus();

            $bloodRequest->update([
                'status'       => 'terpenuhi',
                'handled_by'   => $officer->id,
                'fulfilled_at' => now(),
                'catatan_pmi'  => $request->catatan_pmi,
            ]);

            Notification::create([
                'recipient_type' => 'user',
                'recipient_id'   => $bloodRequest->user_id,
                'judul'          => '✅ Permintaan Darah Terpenuhi',
                'pesan'          => "Darah {$bloodRequest->labelDarah()} untuk "
                    . "{$bloodRequest->nama_pasien} siap diambil di PMI.",
                'tipe'           => 'blood_fulfilled',
                'ref_id'         => $bloodRequest->id,
                'ref_type'       => BloodRequest::class,
            ]);

            if ($bloodRequest->user?->fcm_token) {
                $this->fcmService->sendToToken(
                    $bloodRequest->user->fcm_token,
                    '✅ Permintaan Darah Terpenuhi',
                    "Darah {$bloodRequest->labelDarah()} siap diambil di PMI Bukittinggi.",
                    ['type' => 'blood_fulfilled', 'request_id' => (string) $bloodRequest->id]
                );
            }
        });

        return back()->with('success', 'Permintaan darah berhasil dipenuhi dan stok dikurangi.');
    }

    public function tolak(Request $request, int $id)
    {
        $request->validate([
            'catatan_pmi' => ['required', 'string', 'min:5'],
        ]);

        $bloodRequest = BloodRequest::findOrFail($id);
        $officer      = Auth::guard('officer')->user();

        $bloodRequest->update([
            'status'      => 'ditolak',
            'handled_by'  => $officer->id,
            'catatan_pmi' => $request->catatan_pmi,
        ]);

        if ($bloodRequest->user?->fcm_token) {
            $this->fcmService->sendToToken(
                $bloodRequest->user->fcm_token,
                '❌ Permintaan Darah Ditolak',
                "Permintaan darah tidak dapat dipenuhi. Alasan: {$request->catatan_pmi}",
                ['type' => 'blood_rejected', 'request_id' => (string) $bloodRequest->id]
            );
        }

        return back()->with('success', 'Permintaan darah ditolak.');
    }
}