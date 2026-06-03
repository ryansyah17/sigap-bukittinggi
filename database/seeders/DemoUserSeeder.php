<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BloodDonor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nik'         => '1371010101990001',
                'nama'        => 'Budi Santoso',
                'nomor_hp'    => '08122222201',
                'password'    => Hash::make('user123'),
                'alamat'      => 'Jl. Ahmad Yani No.10',
                'kelurahan'   => 'Aur Tajungkang Tengah Sawah',
                'kecamatan'   => 'Guguk Panjang',
                'kota'        => 'bukittinggi',
                'is_verified' => true,
                'is_active'   => true,
                'darah'       => ['golongan' => 'A', 'rhesus' => '+'],
            ],
            [
                'nik'         => '1371010101990002',
                'nama'        => 'Siti Rahmah',
                'nomor_hp'    => '08122222202',
                'password'    => Hash::make('user123'),
                'alamat'      => 'Jl. Sudirman No.5',
                'kelurahan'   => 'Belakang Balok',
                'kecamatan'   => 'Aur Birugo Tigo Baleh',
                'kota'        => 'bukittinggi',
                'is_verified' => true,
                'is_active'   => true,
                'darah'       => ['golongan' => 'O', 'rhesus' => '+'],
            ],
            [
                'nik'         => '1371010101990003',
                'nama'        => 'Ahmad Fauzi',
                'nomor_hp'    => '08122222203',
                'password'    => Hash::make('user123'),
                'alamat'      => 'Jl. Panorama No.20',
                'kelurahan'   => 'Bukit Cangang Kayu Ramang',
                'kecamatan'   => 'Guguk Panjang',
                'kota'        => 'bukittinggi',
                'is_verified' => true,
                'is_active'   => true,
                'darah'       => ['golongan' => 'B', 'rhesus' => '-'],
            ],
        ];

        foreach ($users as $data) {
            $darah = $data['darah'];
            unset($data['darah']);

            $user = User::updateOrCreate(
                ['nik' => $data['nik']],
                $data
            );

            BloodDonor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'golongan'    => $darah['golongan'],
                    'rhesus'      => $darah['rhesus'],
                    'is_available' => true,
                ]
            );
        }

        $this->command->info('Demo user masyarakat berhasil dibuat.');
        $this->command->table(
            ['Nama', 'NIK', 'No HP', 'Password'],
            collect($users)->map(fn($u) => [
                $u['nama'], $u['nik'], $u['nomor_hp'], 'user123'
            ])->toArray()
        );
    }
}