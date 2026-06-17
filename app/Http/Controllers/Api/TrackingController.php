<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SseService;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function __construct(
        protected SseService $sseService
    ) {}

    /**
     * SSE: Stream lokasi semua unit (ambulans + damkar + bencana)
     * Flutter subscribe ke endpoint ini untuk update peta real-time
     */
    public function streamUnit(Request $request)
    {
        return $this->sseService->streamUnitLokasi();
    }

    /**
     * SSE: Stream status satu laporan tertentu
     * Flutter subscribe untuk tracking laporan milik user
     */
    public function streamLaporan(Request $request, int $reportId)
    {
        // Pastikan laporan milik user yang login
        $report = \App\Models\EmergencyReport::where('user_id', $request->user()->id)
            ->findOrFail($reportId);

        return $this->sseService->streamStatusLaporan($reportId);
    }

    /**
     * Snapshot unit saat ini (non-SSE, untuk load awal peta)
     */
    public function snapshotUnit(Request $request)
    {
        $ambulances = \App\Models\AmbulanceUnit::with('hospital:id,nama')
            ->whereNotNull('lat')
            ->get()
            ->map(fn($u) => [
                'id'       => $u->id,
                'type'     => 'ambulans',
                'nomor'    => $u->nomor_kendaraan,
                'status'   => $u->status,
                'lat'      => $u->lat,
                'lng'      => $u->lng,
                'instansi' => $u->hospital?->nama,
            ]);

        $fireUnits = \App\Models\FireUnit::with('fireStation:id,nama')
            ->whereNotNull('lat')
            ->get()
            ->map(fn($u) => [
                'id'       => $u->id,
                'type'     => 'damkar',
                'nomor'    => $u->nomor_kendaraan,
                'tipe'     => $u->tipe,
                'status'   => $u->status,
                'lat'      => $u->lat,
                'lng'      => $u->lng,
                'instansi' => $u->fireStation?->nama,
            ]);

        $disasters = \App\Models\Disaster::where('status', 'aktif')
            ->with('evacuationPoints:id,disaster_id,nama,lat,lng,status')
            ->get();

        return $this->success([
            'ambulances' => $ambulances,
            'fire_units' => $fireUnits,
            'disasters'  => $disasters,
            'timestamp'  => now()->toDateTimeString(),
        ], 'Snapshot unit berhasil diambil.');
    }
}