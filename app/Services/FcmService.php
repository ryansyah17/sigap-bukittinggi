<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private string $apiUrl = 'https://fcm.googleapis.com/v1/projects/{project_id}/messages:send';

    /**
     * Kirim notifikasi ke satu device via FCM token
     */
    public function sendToToken(
        string $fcmToken,
        string $title,
        string $body,
        array $data = []
    ): bool {
        try {
            $serverKey = config('services.fcm.server_key');

            if (!$serverKey) {
                Log::warning('FCM server key belum dikonfigurasi.');
                return false;
            }

            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type'  => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'to'           => $fcmToken,
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                    'sound' => 'default',
                ],
                'data'         => array_merge($data, [
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                ]),
                'priority'     => 'high',
            ]);

            if ($response->successful()) {
                Log::info("FCM terkirim ke token: {$fcmToken}");
                return true;
            }

            Log::error('FCM gagal: ' . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error('FCM exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim notifikasi ke banyak token sekaligus (multicast)
     */
    public function sendToMultipleTokens(
        array $fcmTokens,
        string $title,
        string $body,
        array $data = []
    ): int {
        $fcmTokens = array_filter($fcmTokens);

        if (empty($fcmTokens)) return 0;

        $chunks  = array_chunk($fcmTokens, 500); // FCM limit 500 per request
        $success = 0;

        foreach ($chunks as $chunk) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'key=' . config('services.fcm.server_key'),
                    'Content-Type'  => 'application/json',
                ])->post('https://fcm.googleapis.com/fcm/send', [
                    'registration_ids' => array_values($chunk),
                    'notification'     => [
                        'title' => $title,
                        'body'  => $body,
                        'sound' => 'default',
                    ],
                    'data'             => array_merge($data, [
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    ]),
                    'priority'         => 'high',
                ]);

                if ($response->successful()) {
                    $result   = $response->json();
                    $success += $result['success'] ?? 0;
                }
            } catch (\Exception $e) {
                Log::error('FCM multicast error: ' . $e->getMessage());
            }
        }

        return $success;
    }

    /**
     * Notifikasi khusus: laporan diterima
     */
    public function notifLaporanDiterima(string $fcmToken, int $reportId): void
    {
        $this->sendToToken(
            $fcmToken,
            '✅ Laporan Diterima',
            'Laporan darurat Anda telah diterima dan sedang diverifikasi.',
            ['type' => 'report_update', 'report_id' => (string) $reportId]
        );
    }

    /**
     * Notifikasi khusus: laporan sedang diproses
     */
    public function notifLaporanDiproses(string $fcmToken, int $reportId): void
    {
        $this->sendToToken(
            $fcmToken,
            '🚨 Bantuan Sedang Menuju Lokasi',
            'Unit darurat sedang dalam perjalanan ke lokasi Anda.',
            ['type' => 'report_update', 'report_id' => (string) $reportId]
        );
    }

    /**
     * Notifikasi khusus: laporan selesai
     */
    public function notifLaporanSelesai(string $fcmToken, int $reportId): void
    {
        $this->sendToToken(
            $fcmToken,
            '✅ Laporan Selesai',
            'Laporan Anda telah ditangani. Berikan rating untuk layanan kami.',
            ['type' => 'report_selesai', 'report_id' => (string) $reportId]
        );
    }

    /**
     * Broadcast alert bencana ke seluruh area
     */
    public function broadcastBencana(
        array $fcmTokens,
        string $judul,
        string $pesan,
        int $disasterId
    ): int {
        return $this->sendToMultipleTokens(
            $fcmTokens,
            "⚠️ {$judul}",
            $pesan,
            ['type' => 'disaster_alert', 'disaster_id' => (string) $disasterId]
        );
    }
}