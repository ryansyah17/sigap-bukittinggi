<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfficerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'nama'     => $this->nama,
            'email'    => $this->email,
            'instansi' => $this->instansi,
            'jabatan'  => $this->jabatan,
            'nomor_hp' => $this->nomor_hp,
            'foto'     => $this->foto
                ? asset('storage/' . $this->foto)
                : null,
            'roles'       => $this->getRoleNames(),
            'permissions' => $this->getAllPermissions()->pluck('name'),
            'unit'        => $this->when(
                $this->unit_id,
                fn() => [
                    'id'   => $this->unit_id,
                    'type' => $this->unit_type,
                    'nama' => $this->unit?->nama ?? null,
                ]
            ),
            'is_active'  => $this->is_active,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}