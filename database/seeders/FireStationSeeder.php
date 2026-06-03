<?php

namespace Database\Seeders;

use App\Models\FireStation;
use App\Models\FireUnit;
use Illuminate\Database\Seeder;

class FireStationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            [
                'nama'                    => 'Pos Damkar Bukittinggi',
                'alamat'                  => 'Jl. A. Yani No.1, Bukittinggi',
                'lat'                     => -0.3048,
                'lng'                     => 100.3703,
                'telepon'                 => '0752-21113',
                'wilayah_tanggung_jawab'  => 'Kota Bukittinggi',
                'kota'                    => 'bukittinggi',
                'units' => [
                    ['nomor' => 'PKR-BKT-001', 'tipe' => 'pemadam'],
                    ['nomor' => 'PKR-BKT-002', 'tipe' => 'pemadam'],
                    ['nomor' => 'PKR-BKT-003', 'tipe' => 'tangki'],
                    ['nomor' => 'PKR-BKT-004', 'tipe' => 'rescue'],
                ],
            ],
            [
                'nama'                    => 'Pos Damkar Agam',
                'alamat'                  => 'Jl. Sudirman, Lubuk Basung',
                'lat'                     => -0.3134,
                'lng'                     => 99.8560,
                'telepon'                 => '0752-76001',
                'wilayah_tanggung_jawab'  => 'Kabupaten Agam',
                'kota'                    => 'agam',
                'units' => [
                    ['nomor' => 'PKR-AGM-001', 'tipe' => 'pemadam'],
                    ['nomor' => 'PKR-AGM-002', 'tipe' => 'pemadam'],
                    ['nomor' => 'PKR-AGM-003', 'tipe' => 'tangki'],
                ],
            ],
            [
                'nama'                    => 'Pos Damkar Padang Panjang',
                'alamat'                  => 'Jl. Sutan Syahrir, Padang Panjang',
                'lat'                     => -0.4698,
                'lng'                     => 100.3987,
                'telepon'                 => '0752-82001',
                'wilayah_tanggung_jawab'  => 'Kota Padang Panjang',
                'kota'                    => 'padang_panjang',
                'units' => [
                    ['nomor' => 'PKR-PDG-001', 'tipe' => 'pemadam'],
                    ['nomor' => 'PKR-PDG-002', 'tipe' => 'tangki'],
                ],
            ],
        ];

        foreach ($stations as $data) {
            $units = $data['units'];
            unset($data['units']);

            $station = FireStation::updateOrCreate(
                ['nama' => $data['nama']],
                $data
            );

            foreach ($units as $unit) {
                FireUnit::updateOrCreate(
                    [
                        'fire_station_id' => $station->id,
                        'nomor_kendaraan' => $unit['nomor'],
                    ],
                    [
                        'tipe'   => $unit['tipe'],
                        'status' => 'tersedia',
                        'lat'    => $station->lat,
                        'lng'    => $station->lng,
                    ]
                );
            }
        }

        $this->command->info('Data pos damkar & unit pemadam berhasil dibuat.');
    }
}