<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BloodRequestStoreRequest;
use App\Models\BloodDonor;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\Notification;
use App\Services\FcmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BloodController extends Controller
{
    public function __construct(protected FcmService $fcmService) {}

    // Lihat semua stok darah
    public function stocks(): JsonResponse
    {
        $stocks = BloodStock::orderBy('golongan')
            ->orderBy('rhesus', 'desc')
            ->get()
            ->map(fn($s) => [
                'id'             => $s->id,
                'golongan'       => $s->golongan,
                'rhesus'         => $s->rhesus,
                'label'          => $s->labelLengkap(),
                'jumlah_kantong' => $s->jumlah_kantong,
                'status'         => $s->status,
                'updated_at'     => $s->updated_at->toDateTimeString(),
            ]);

        return $this->success($stocks, 'Stok darah berhasil diambil.');
    }

    // Buat permintaan donor darah
    public function requestBlood(BloodRequestStoreRequest $request): JsonResponse
    {
        $user         = $request->user();
        $data         = $request->validated();
        $data['urgency'] = $data['urgency'] ?? 'normal';

        $bloodRequest = BloodRequest::create(array_merge($data, [
            'user_id' => $user->id,
            'status'  => 'menunggu',
        ]));

        // Notifikasi ke petugas PMI
        $pmiTokens = \App\Models\Officer::where('instansi', 'pmi')
            ->whereNotNull('fcm_token')
            ->pluck('fcm_token')
            ->toArray();

        if (!empty($pmiTokens)) {
            $this->fcmService->sendToMultipleTokens(
                $pmiTokens,
                '🩸 Permintaan Darah Masuk',
                "Butuh darah {$bloodRequest->labelDarah()} untuk {$bloodRequest->nama_pasien}. "
                    . "Urgency: {$bloodRequest->urgency}.",
                ['type' => 'blood_request', 'request_id' => (string) $bloodRequest->id]
            );
        }

        return $this->success(
            $bloodRequest->load('user'),
            'Permintaan donor darah berhasil dikirim.',
            201
        );
    }

    // Riwayat permintaan darah milik user
    public function myRequests(Request $request): JsonResponse
    {
        $requests = BloodRequest::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn($r) => [
                'id'             => $r->id,
                'nama_pasien'    => $r->nama_pasien,
                'golongan'       => $r->golongan,
                'rhesus'         => $r->rhesus,
                'label_darah'    => $r->labelDarah(),
                'jumlah_kantong' => $r->jumlah_kantong,
                'rs_tujuan'      => $r->rs_tujuan,
                'urgency'        => $r->urgency,
                'status'         => $r->status,
                'catatan_pmi'    => $r->catatan_pmi,
                'created_at'     => $r->created_at->toDateTimeString(),
                'fulfilled_at'   => $r->fulfilled_at?->toDateTimeString(),
            ]);

        return $this->success($requests, 'Riwayat permintaan darah.');
    }

    // Daftar sebagai pendonor
    public function registerDonor(Request $request): JsonResponse
    {
        $request->validate([
            'golongan'          => ['required', 'in:A,B,AB,O'],
            'rhesus'            => ['required', 'in:+,-'],
            'tanggal_lahir'     => ['nullable', 'date'],
            'berat_badan'       => ['nullable', 'integer', 'min:45'],
            'catatan_kesehatan' => ['nullable', 'string'],
        ]);

        $user  = $request->user();
        $donor = BloodDonor::updateOrCreate(
            ['user_id' => $user->id],
            [
                'golongan'          => $request->golongan,
                'rhesus'            => $request->rhesus,
                'tanggal_lahir'     => $request->tanggal_lahir,
                'berat_badan'       => $request->berat_badan,
                'catatan_kesehatan' => $request->catatan_kesehatan,
                'is_available'      => true,
            ]
        );

        return $this->success($donor, 'Berhasil terdaftar sebagai pendonor.');
    }

    // Update ketersediaan donor
    public function toggleAvailable(Request $request): JsonResponse
    {
        $donor = BloodDonor::where('user_id', $request->user()->id)
            ->firstOrFail();

        $donor->update(['is_available' => !$donor->is_available]);

        $status = $donor->is_available ? 'tersedia' : 'tidak tersedia';

        return $this->success(
            ['is_available' => $donor->is_available],
            "Status donor diperbarui menjadi {$status}."
        );
    }
}