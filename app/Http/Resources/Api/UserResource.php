<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nik'         => $this->nik,
            'nama'        => $this->nama,
            'nomor_hp'    => $this->nomor_hp,
            'alamat'      => $this->alamat,
            'rt'          => $this->rt,
            'rw'          => $this->rw,
            'kelurahan'   => $this->kelurahan,
            'kecamatan'   => $this->kecamatan,
            'kota'        => $this->kota,
            'foto_profil' => $this->foto_profil
                ? asset('storage/' . $this->foto_profil)
                : null,
            'is_verified' => $this->is_verified,
            'is_active'   => $this->is_active,
            'created_at'  => $this->created_at?->toDateTimeString(),
        ];
    }
}