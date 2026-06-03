<?php

namespace Database\Seeders;

use App\Models\Officer;
use App\Models\Hospital;
use App\Models\FireStation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OfficerSeeder extends Seeder
{
    public function run(): void
    {
        $rsAchmad   = Hospital::where('nama', 'RSUD Achmad Mochtar')->first();
        $rsYarsi    = Hospital::where('nama', 'RS Yarsi Bukittinggi')->first();
        $pkm1       = Hospital::where('nama', 'Puskesmas Gulai Bancah')->first();
        $damkarBkt  = FireStation::where('kota', 'bukittinggi')->first();
        $damkarAgam = FireStation::where('kota', 'agam')->first();

        $officers = [
            // PMI
            [
                'nama'      => 'Admin PMI Bukittinggi',
                'email'     => 'pmi@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'pmi',
                'jabatan'   => 'Kepala Unit PMI',
                'nomor_hp'  => '08111111101',
                'role'      => 'pmi',
                'unit_id'   => null,
                'unit_type' => null,
            ],
            // RSUD Achmad Mochtar
            [
                'nama'      => 'Admin RSUD Achmad Mochtar',
                'email'     => 'rsam@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'rs',
                'jabatan'   => 'Koordinator IGD',
                'nomor_hp'  => '08111111102',
                'role'      => 'rs',
                'unit_id'   => $rsAchmad?->id,
                'unit_type' => 'App\\Models\\Hospital',
            ],
            // RS Yarsi
            [
                'nama'      => 'Admin RS Yarsi',
                'email'     => 'rsyarsi@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'rs',
                'jabatan'   => 'Koordinator IGD',
                'nomor_hp'  => '08111111103',
                'role'      => 'rs',
                'unit_id'   => $rsYarsi?->id,
                'unit_type' => 'App\\Models\\Hospital',
            ],
            // Puskesmas
            [
                'nama'      => 'Admin Puskesmas Gulai Bancah',
                'email'     => 'pkm.gulaibancah@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'puskesmas',
                'jabatan'   => 'Kepala Puskesmas',
                'nomor_hp'  => '08111111104',
                'role'      => 'puskesmas',
                'unit_id'   => $pkm1?->id,
                'unit_type' => 'App\\Models\\Hospital',
            ],
            // Damkar Bukittinggi
            [
                'nama'      => 'Admin Damkar Bukittinggi',
                'email'     => 'damkar.bkt@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'damkar',
                'jabatan'   => 'Kepala Regu Pemadam',
                'nomor_hp'  => '08111111105',
                'role'      => 'damkar',
                'unit_id'   => $damkarBkt?->id,
                'unit_type' => 'App\\Models\\FireStation',
            ],
            // Damkar Agam
            [
                'nama'      => 'Admin Damkar Agam',
                'email'     => 'damkar.agam@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'damkar',
                'jabatan'   => 'Kepala Regu Pemadam',
                'nomor_hp'  => '08111111106',
                'role'      => 'damkar',
                'unit_id'   => $damkarAgam?->id,
                'unit_type' => 'App\\Models\\FireStation',
            ],
            // BPBD
            [
                'nama'      => 'Admin BPBD Bukittinggi',
                'email'     => 'bpbd@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'bpbd',
                'jabatan'   => 'Kepala Seksi BPBD',
                'nomor_hp'  => '08111111107',
                'role'      => 'bpbd',
                'unit_id'   => null,
                'unit_type' => null,
            ],
        ];

        foreach ($officers as $data) {
            $role = $data['role'];
            unset($data['role']);

            $officer = Officer::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, ['is_active' => true])
            );

            $officer->assignRole($role);
        }

        $this->command->info('Data officer per instansi berhasil dibuat.');
        $this->command->table(
            ['Instansi', 'Email', 'Password'],
            collect($officers)->map(fn($o) => [
                $o['instansi'], $o['email'], 'Sigap@2025'
            ])->toArray()
        );
    }
}