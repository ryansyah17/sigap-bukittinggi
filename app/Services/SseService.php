<?php

namespace App\Services;

use App\Models\AmbulanceUnit;
use App\Models\FireUnit;
use App\Models\Disaster;
use App\Models\EvacuationPoint;
use Illuminate\Http\Response;

class SseService
{
    /**
     * Stream lokasi semua unit aktif (ambulans + damkar)
     * Digunakan oleh Flutter untuk real-time tracking di peta
     */
    public function streamUnitLokasi(): Response
    {
        return response()->stream(function () {

            // Nonaktifkan output buffer
            if (ob_get_level()) ob_end_clean();

            $iteration = 0;
            $maxIterations = 120; // max 10 menit (5 detik x 120)

            while ($iteration < $maxIterations) {

                if (connection_aborted()) break;

                $data = $this->getUnitData();

                echo "data: " . json_encode($data) . "\n\n";

                if (ob_get_level()) ob_flush();
                flush();

                $iteration++;
                sleep(5); // update tiap 5 detik
            }

            // Kirim signal selesai
            echo "data: " . json_encode(['type' => 'stream_end']) . "\n\n";
            if (ob_get_level()) ob_flush();
            flush();

        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
            'Connection'        => 'keep-alive',
        ]);
    }

    /**
     * Stream status laporan spesifik (untuk tracking laporan user)
     */
    public function streamStatusLaporan(int $reportId): Response
    {
        return response()->stream(function () use ($reportId) {

            if (ob_get_level()) ob_end_clean();

            $lastStatus = null;
            $iteration  = 0;
            $maxIter    = 240; // max 20 menit

            while ($iteration < $maxIter) {

                if (connection_aborted()) break;

                $report = \App\Models\EmergencyReport::with([
                    'assignedUnit',
                    'handledBy',
                ])->find($reportId);

                if (!$report) {
                    echo "data: " . json_encode([
                        'type'    => 'error',
                        'message' => 'Laporan tidak ditemukan.',
                    ]) . "\n\n";
                    flush();
                    break;
                }

                // Kirim update hanya jika status berubah
                if ($report->status !== $lastStatus) {
                    $lastStatus = $report->status;

                    echo "data: " . json_encode([
                        'type'         => 'status_update',
                        'report_id'    => $report->id,
                        'status'       => $report->status,
                        'status_label' => match($report->status) {
                            'masuk'        => 'Laporan Masuk',
                            'diverifikasi' => 'Diverifikasi',
                            'diproses'     => 'Sedang Diproses',
                            'selesai'      => 'Selesai',
                            'ditolak'      => 'Ditolak',
                            default        => $report->status,
                        },
                        'unit'         => $report->assigned_unit_id ? [
                            'nama' => $report->assignedUnit?->nama
                                ?? $report->assignedUnit?->nomor_kendaraan,
                            'lat'  => $report->assignedUnit?->lat,
                            'lng'  => $report->assignedUnit?->lng,
                        ] : null,
                        'updated_at'   => now()->toDateTimeString(),
                    ]) . "\n\n";

                    if (ob_get_level()) ob_flush();
                    flush();

                    // Hentikan stream jika laporan sudah selesai/ditolak
                    if (in_array($report->status, ['selesai', 'ditolak'])) {
                        break;
                    }
                }

                $iteration++;
                sleep(5);
            }

        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
            'Connection'        => 'keep-alive',
        ]);
    }

    private function getUnitData(): array
    {
        $ambulances = AmbulanceUnit::with('hospital:id,nama')
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->get()
            ->map(fn($u) => [
                'id'       => $u->id,
                'type'     => 'ambulans',
                'nomor'    => $u->nomor_kendaraan,
                'status'   => $u->status,
                'lat'      => $u->lat,
                'lng'      => $u->lng,
                'instansi' => $u->hospital?->nama,
                'updated'  => $u->lokasi_updated_at?->toDateTimeString(),
            ]);

        $fireUnits = FireUnit::with('fireStation:id,nama')
            ->whereNotNull('lat')
            ->whereNotNull('lng')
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
                'updated'  => $u->lokasi_updated_at?->toDateTimeString(),
            ]);

        $disasters = Disaster::where('status', 'aktif')
            ->with('evacuationPoints:id,disaster_id,nama,lat,lng,status,jumlah_pengungsi,kapasitas')
            ->get()
            ->map(fn($d) => [
                'id'               => $d->id,
                'type'             => 'disaster',
                'nama'             => $d->nama,
                'tipe'             => $d->tipe,
                'lat'              => $d->lat,
                'lng'              => $d->lng,
                'radius'           => $d->radius_dampak,
                'evacuation_points'=> $d->evacuationPoints,
            ]);

        return [
            'type'       => 'unit_update',
            'timestamp'  => now()->toDateTimeString(),
            'ambulances' => $ambulances,
            'fire_units' => $fireUnits,
            'disasters'  => $disasters,
        ];
    }
}