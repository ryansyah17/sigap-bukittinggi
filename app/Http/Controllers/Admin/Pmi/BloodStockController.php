<?php

namespace App\Http\Controllers\Admin\Pmi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Pmi\UpdateBloodStockRequest;
use App\Models\BloodStock;
use App\Models\BloodDonor;
use App\Models\BloodRequest;
use App\Services\FcmService;
use Illuminate\Http\Request;

class BloodStockController extends Controller
{
    public function __construct(protected FcmService $fcmService) {}

    public function index()
    {
        $stocks = BloodStock::orderBy('golongan')
            ->orderBy('rhesus', 'desc')
            ->get();

        return view('admin.pmi.blood-stock.index', compact('stocks'));
    }

    public function update(UpdateBloodStockRequest $request, int $id)
    {
        $stock  = BloodStock::findOrFail($id);
        $jumlah = $request->jumlah_kantong;

        $stock->update([
            'jumlah_kantong' => $jumlah,
        ]);

        $stock->syncStatus();

        // Jika stok kritis, notifikasi ke pendonor cocok
        if ($stock->status === 'kritis') {
            $this->notifikasiDonorKritis($stock);
        }

        return back()->with('success',
            "Stok darah {$stock->labelLengkap()} diperbarui menjadi {$jumlah} kantong."
        );
    }

    public function tambah(Request $request, int $id)
    {
        $request->validate([
            'tambah' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $stock = BloodStock::findOrFail($id);
        $stock->increment('jumlah_kantong', $request->tambah);
        $stock->syncStatus();

        return back()->with('success',
            "Stok {$stock->labelLengkap()} berhasil ditambah {$request->tambah} kantong."
        );
    }

    public function kurangi(Request $request, int $id)
    {
        $request->validate([
            'kurangi' => ['required', 'integer', 'min:1'],
        ]);

        $stock = BloodStock::findOrFail($id);

        if ($request->kurangi > $stock->jumlah_kantong) {
            return back()->with('error',
                "Stok tidak mencukupi. Stok saat ini: {$stock->jumlah_kantong} kantong."
            );
        }

        $stock->decrement('jumlah_kantong', $request->kurangi);
        $stock->syncStatus();

        return back()->with('success',
            "Stok {$stock->labelLengkap()} dikurangi {$request->kurangi} kantong."
        );
    }

    private function notifikasiDonorKritis(BloodStock $stock): void
    {
        $donors = BloodDonor::where('golongan', $stock->golongan)
            ->where('rhesus', $stock->rhesus)
            ->where('is_available', true)
            ->with('user')
            ->get();

        $tokens = $donors
            ->filter(fn($d) => $d->user?->fcm_token && $d->bisaDonorLagi())
            ->pluck('user.fcm_token')
            ->toArray();

        if (!empty($tokens)) {
            $this->fcmService->sendToMultipleTokens(
                $tokens,
                '🩸 Stok Darah Kritis!',
                "Stok darah golongan {$stock->labelLengkap()} sangat menipis. "
                    . "Anda terdaftar sebagai pendonor cocok. Mohon segera hubungi PMI.",
                [
                    'type'     => 'blood_critical',
                    'golongan' => $stock->golongan,
                    'rhesus'   => $stock->rhesus,
                ]
            );
        }
    }
}