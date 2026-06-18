<?php

namespace App\Http\Controllers\Admin\Pmi;

use App\Http\Controllers\Controller;
use App\Models\BloodDonor;
use App\Models\BloodStock;
use App\Services\FcmService;
use Illuminate\Http\Request;

class BloodDonorController extends Controller
{
    public function __construct(protected FcmService $fcmService) {}

    public function index(Request $request)
    {
        $donors = BloodDonor::with('user')
            ->when($request->golongan, fn($q) =>
                $q->where('golongan', $request->golongan)
            )
            ->when($request->rhesus, fn($q) =>
                $q->where('rhesus', $request->rhesus)
            )
            ->when($request->available === '1', fn($q) =>
                $q->where('is_available', true)
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total'     => BloodDonor::count(),
            'tersedia'  => BloodDonor::where('is_available', true)->count(),
        ];

        return view('admin.pmi.blood-donors.index', compact('donors', 'stats'));
    }

    public function cariCocok(Request $request)
    {
        $golongan = $request->golongan;
        $rhesus   = $request->rhesus;
        $donors   = collect(); // default kosong
        $searched = false;

        if ($golongan && $rhesus) {
            $searched = true;
            $donors   = BloodDonor::with('user')
                ->where('golongan', $golongan)
                ->where('rhesus', $rhesus)
                ->where('is_available', true)
                ->get()
                ->filter(fn($d) => $d->bisaDonorLagi())
                ->values();
        }

        // Stok darah golongan yang dicari
        $stok = null;
        if ($golongan && $rhesus) {
            $stok = \App\Models\BloodStock::where('golongan', $golongan)
                ->where('rhesus', $rhesus)
                ->first();
        }

        return view('admin.pmi.blood-donors.cocok',
            compact('donors', 'searched', 'stok')
        );
    }

    public function hubungiDonor(Request $request)
    {
        $request->validate([
            'donor_ids' => ['required', 'array', 'min:1'],
            'pesan'     => ['required', 'string', 'min:10'],
        ]);

        $donors = BloodDonor::with('user')
            ->whereIn('id', $request->donor_ids)
            ->get();

        $tokens = $donors
            ->filter(fn($d) => $d->user?->fcm_token)
            ->pluck('user.fcm_token')
            ->toArray();

        if (!empty($tokens)) {
            $this->fcmService->sendToMultipleTokens(
                $tokens,
                '🩸 Dibutuhkan Pendonor Darah',
                $request->pesan,
                ['type' => 'donor_request']
            );
        }

        return back()->with('success',
            "Notifikasi dikirim ke " . count($tokens) . " pendonor."
        );
    }
}