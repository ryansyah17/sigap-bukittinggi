<?php

namespace App\Services;

use App\Models\EmergencyReport;
use App\Models\Notification;
use App\Models\Officer;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EmergencyReportService
{
    public function __construct(
        protected FcmService $fcmService
    ) {}

    /**
     * Buat laporan baru dari masyarakat
     */
    public function buatLaporan(User $user, array $data): EmergencyReport
    {
        return DB::transaction(function () use ($user, $data) {

            // Upload foto jika ada
            $fotoPaths = [];
            if (!empty($data['foto'])) {
                foreach ($data['foto'] as $foto) {
                    $fotoPaths[] = $this->uploadFoto($foto);
                }
            }

            $report = EmergencyReport::create([
                'user_id'       => $user->id,
                'tipe'          => $data['tipe'],
                'deskripsi'     => $data['deskripsi'],
                'foto'          => $fotoPaths,
                'lat'           => $data['lat'],
                'lng'           => $data['lng'],
                'alamat_detail' => $data['alamat_detail'] ?? null,
                'kota'          => $data['kota'] ?? 'bukittinggi',
                'status'        => 'masuk',
            ]);

            // Simpan notifikasi ke DB
            Notification::create([
                'recipient_type' => 'user',
                'recipient_id'   => $user->id,
                'judul'          => 'Laporan Diterima',
                'pesan'          => 'Laporan darurat Anda telah diterima dan akan segera diproses.',
                'tipe'           => 'report_masuk',
                'ref_id'         => $report->id,
                'ref_type'       => EmergencyReport::class,
            ]);

            // Kirim FCM ke user
            if ($user->fcm_token) {
                $this->fcmService->notifLaporanDiterima(
                    $user->fcm_token,
                    $report->id
                );
            }

            // Notifikasi ke petugas yang relevan
            $this->notifikasiPetugas($report);

            Log::info("Laporan #{$report->id} dibuat oleh user #{$user->id}");

            return $report;
        });
    }

    /**
     * Update status laporan oleh petugas
     */
    public function updateStatus(
        EmergencyReport $report,
        string $status,
        Officer $officer,
        array $extra = []
    ): EmergencyReport {
        return DB::transaction(function () use ($report, $status, $officer, $extra) {

            $updateData = array_merge([
                'status'     => $status,
                'handled_by' => $officer->id,
            ], $extra);

            if ($status === 'diproses' && !$report->response_at) {
                $updateData['response_at'] = now();
            }

            if ($status === 'selesai') {
                $updateData['selesai_at'] = now();
            }

            $report->update($updateData);

            // Notifikasi ke user pelapor
            $user = $report->user;
            $this->simpanNotifUser($report, $status);

            if ($user->fcm_token) {
                match($status) {
                    'diproses' => $this->fcmService->notifLaporanDiproses(
                        $user->fcm_token, $report->id
                    ),
                    'selesai'  => $this->fcmService->notifLaporanSelesai(
                        $user->fcm_token, $report->id
                    ),
                    default    => null,
                };
            }

            return $report->fresh(['user', 'assignedUnit', 'handledBy']);
        });
    }

    /**
     * Assign unit ke laporan
     */
    public function assignUnit(
        EmergencyReport $report,
        string $unitType,
        int $unitId
    ): EmergencyReport {
        $report->update([
            'assigned_unit_type' => $unitType,
            'assigned_unit_id'   => $unitId,
            'status'             => 'diverifikasi',
        ]);

        return $report->fresh();
    }

    /**
     * Beri rating layanan
     */
    public function beriRating(EmergencyReport $report, int $rating): void
    {
        if ($report->status !== 'selesai') {
            throw new \Exception('Laporan belum selesai, tidak bisa diberi rating.');
        }

        if ($report->rating !== null) {
            throw new \Exception('Rating sudah pernah diberikan.');
        }

        $report->update(['rating' => $rating]);
    }

    /**
     * Upload foto laporan ke storage lokal
     */
    private function uploadFoto(UploadedFile $foto): string
    {
        $filename = Str::uuid() . '.' . $foto->getClientOriginalExtension();
        $path     = $foto->storeAs('reports', $filename, 'public');
        return $path;
    }

    /**
     * Kirim notifikasi ke petugas berdasarkan tipe laporan
     */
    private function notifikasiPetugas(EmergencyReport $report): void
    {
        $instansi = match($report->tipe) {
            'kebakaran'               => ['damkar'],
            'medis', 'kecelakaan'     => ['rs', 'puskesmas'],
            'banjir', 'longsor', 'gempa' => ['bpbd'],
            default                   => ['bpbd', 'damkar'],
        };

        $officers = Officer::whereIn('instansi', $instansi)
            ->whereNotNull('fcm_token')
            ->where('is_active', true)
            ->pluck('fcm_token')
            ->toArray();

        if (!empty($officers)) {
            $this->fcmService->sendToMultipleTokens(
                $officers,
                '🚨 Laporan Darurat Masuk',
                "Laporan {$report->tipe} di {$report->alamat_detail}. Segera tindak lanjuti.",
                [
                    'type'      => 'new_report',
                    'report_id' => (string) $report->id,
                    'tipe'      => $report->tipe,
                ]
            );
        }
    }

    /**
     * Simpan notifikasi ke DB untuk user
     */
    private function simpanNotifUser(EmergencyReport $report, string $status): void
    {
        $messages = [
            'diverifikasi' => ['Laporan Diverifikasi', 'Laporan Anda telah diverifikasi oleh petugas.'],
            'diproses'     => ['Bantuan Dalam Perjalanan', 'Unit darurat sedang menuju lokasi Anda.'],
            'selesai'      => ['Laporan Selesai', 'Laporan Anda telah ditangani. Berikan rating untuk layanan kami.'],
            'ditolak'      => ['Laporan Ditolak', 'Laporan Anda ditolak. Hubungi kami jika ada pertanyaan.'],
        ];

        if (!isset($messages[$status])) return;

        [$judul, $pesan] = $messages[$status];

        Notification::create([
            'recipient_type' => 'user',
            'recipient_id'   => $report->user_id,
            'judul'          => $judul,
            'pesan'          => $pesan,
            'tipe'           => 'report_update',
            'ref_id'         => $report->id,
            'ref_type'       => EmergencyReport::class,
        ]);
    }
}