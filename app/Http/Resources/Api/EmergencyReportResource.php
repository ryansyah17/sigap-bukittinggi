<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmergencyReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'tipe'           => $this->tipe,
            'tipe_label'     => $this->labelTipe(),
            'deskripsi'      => $this->deskripsi,
            'foto'           => $this->fotoUrls(),
            'lat'            => $this->lat,
            'lng'            => $this->lng,
            'alamat_detail'  => $this->alamat_detail,
            'kota'           => $this->kota,
            'status'         => $this->status,
            'status_label'   => $this->labelStatus(),
            'status_color'   => $this->colorStatus(),
            'user'           => [
                'id'       => $this->user->id,
                'nama'     => $this->user->nama,
                'nomor_hp' => $this->user->nomor_hp,
            ],
            'assigned_unit'  => $this->when(
                $this->assigned_unit_id,
                fn() => [
                    'id'   => $this->assigned_unit_id,
                    'type' => $this->assigned_unit_type,
                    'nama' => $this->assignedUnit?->nama
                        ?? $this->assignedUnit?->nomor_kendaraan
                        ?? null,
                ]
            ),
            'handled_by'     => $this->when(
                $this->handled_by,
                fn() => [
                    'id'       => $this->handledBy?->id,
                    'nama'     => $this->handledBy?->nama,
                    'instansi' => $this->handledBy?->instansi,
                ]
            ),
            'response_at'    => $this->response_at?->toDateTimeString(),
            'selesai_at'     => $this->selesai_at?->toDateTimeString(),
            'rating'         => $this->rating,
            'catatan_petugas'=> $this->catatan_petugas,
            'created_at'     => $this->created_at->toDateTimeString(),
            'waktu_lalu'     => $this->created_at->diffForHumans(),
        ];
    }

    private function labelTipe(): string
    {
        return match($this->tipe) {
            'kebakaran'  => 'Kebakaran',
            'banjir'     => 'Banjir',
            'longsor'    => 'Tanah Longsor',
            'gempa'      => 'Gempa Bumi',
            'kecelakaan' => 'Kecelakaan',
            'medis'      => 'Darurat Medis',
            default      => 'Lainnya',
        };
    }

    private function labelStatus(): string
    {
        return match($this->status) {
            'masuk'       => 'Laporan Masuk',
            'diverifikasi'=> 'Diverifikasi',
            'diproses'    => 'Sedang Diproses',
            'selesai'     => 'Selesai',
            'ditolak'     => 'Ditolak',
            default       => $this->status,
        };
    }

    private function colorStatus(): string
    {
        return match($this->status) {
            'masuk'        => '#F59E0B',
            'diverifikasi' => '#3B82F6',
            'diproses'     => '#8B5CF6',
            'selesai'      => '#10B981',
            'ditolak'      => '#EF4444',
            default        => '#6B7280',
        };
    }

    private function fotoUrls(): array
    {
        if (!$this->foto) return [];

        return collect($this->foto)
            ->map(fn($path) => asset('storage/' . $path))
            ->toArray();
    }
}