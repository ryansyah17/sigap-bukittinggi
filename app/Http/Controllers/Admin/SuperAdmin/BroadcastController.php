<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SuperAdmin\BroadcastRequest;
use App\Models\BroadcastAlert;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Support\Facades\Auth;

class BroadcastController extends Controller
{
    public function __construct(protected FcmService $fcmService) {}

    public function index()
    {
        $alerts = BroadcastAlert::with('sentBy')
            ->latest()
            ->paginate(20);

        return view('admin.superadmin.broadcast.index', compact('alerts'));
    }

    public function store(BroadcastRequest $request)
    {
        $officer = Auth::guard('officer')->user();

        // Ambil FCM token user sesuai area
        $query = User::where('is_active', true)
            ->whereNotNull('fcm_token');

        if ($request->area !== 'semua') {
            $query->where('kota', $request->area);
        }

        $tokens = $query->pluck('fcm_token')->toArray();

        $terkirim = $this->fcmService->sendToMultipleTokens(
            $tokens,
            $request->judul,
            $request->pesan,
            ['type' => 'broadcast', 'tipe' => $request->tipe]
        );

        BroadcastAlert::create([
            'judul'           => $request->judul,
            'pesan'           => $request->pesan,
            'tipe'            => $request->tipe,
            'area'            => $request->area,
            'sent_by'         => $officer->id,
            'total_penerima'  => $terkirim,
        ]);

        return back()->with('success',
            "Broadcast berhasil dikirim ke {$terkirim} pengguna."
        );
    }
}