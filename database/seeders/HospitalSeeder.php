<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\AmbulanceUnit;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $hospitals = [
            [
                'nama'          => 'RSUD Achmad Mochtar',
                'tipe'          => 'rs',
                'alamat'        => 'Jl. Dr. A. Rivai, Bukittinggi',
                'lat'           => -0.3057,
                'lng'           => 100.3691,
                'telepon'       => '0752-21013',
                'kapasitas_igd' => 20,
                'igd_tersedia'  => 20,
                'kota'          => 'bukittinggi',
                'ambulans'      => 3,
            ],
            [
                'nama'          => 'RS Yarsi Bukittinggi',
                'tipe'          => 'rs',
                'alamat'        => 'Jl. Kesehatan No.1, Bukittinggi',
                'lat'           => -0.3089,
                'lng'           => 100.3712,
                'telepon'       => '0752-625500',
                'kapasitas_igd' => 10,
                'igd_tersedia'  => 10,
                'kota'          => 'bukittinggi',
                'ambulans'      => 2,
            ],
            [
                'nama'          => 'Puskesmas Gulai Bancah',
                'tipe'          => 'puskesmas',
                'alamat'        => 'Jl. Gulai Bancah, Mandiangin Koto Selayan',
                'lat'           => -0.2981,
                'lng'           => 100.3654,
                'telepon'       => '0752-22315',
                'kapasitas_igd' => 5,
                'igd_tersedia'  => 5,
                'kota'          => 'bukittinggi',
                'ambulans'      => 1,
            ],
            [
                'nama'          => 'Puskesmas Rasimah Ahmad',
                'tipe'          => 'puskesmas',
                'alamat'        => 'Jl. Rasimah Ahmad, Bukittinggi',
                'lat'           => -0.3124,
                'lng'           => 100.3745,
                'telepon'       => '0752-21456',
                'kapasitas_igd' => 5,
                'igd_tersedia'  => 5,
                'kota'          => 'bukittinggi',
                'ambulans'      => 1,
            ],
            [
                'nama'          => 'Puskesmas Tigo Baleh',
                'tipe'          => 'puskesmas',
                'alamat'        => 'Jl. Tigo Baleh, Bukittinggi',
                'lat'           => -0.3201,
                'lng'           => 100.3698,
                'telepon'       => '0752-33221',
                'kapasitas_igd' => 5,
                'igd_tersedia'  => 5,
                'kota'          => 'bukittinggi',
                'ambulans'      => 1,
            ],
            [
                'nama'          => 'RSUD Lubuk Basung',
                'tipe'          => 'rs',
                'alamat'        => 'Jl. Sudirman, Lubuk Basung, Agam',
                'lat'           => -0.3167,
                'lng'           => 99.8542,
                'telepon'       => '0752-76123',
                'kapasitas_igd' => 15,
                'igd_tersedia'  => 15,
                'kota'          => 'agam',
                'ambulans'      => 2,
            ],
            [
                'nama'          => 'RSUD Padang Panjang',
                'tipe'          => 'rs',
                'alamat'        => 'Jl. KH. Ahmad Dahlan, Padang Panjang',
                'lat'           => -0.4667,
                'lng'           => 100.4000,
                'telepon'       => '0752-82345',
                'kapasitas_igd' => 12,
                'igd_tersedia'  => 12,
                'kota'          => 'padang_panjang',
                'ambulans'      => 2,
            ],
        ];

        foreach ($hospitals as $data) {
            $jumlahAmbulan = $data['ambulans'];
            unset($data['ambulans']);

            $hospital = Hospital::updateOrCreate(
                ['nama' => $data['nama']],
                $data
            );

            for ($i = 1; $i <= $jumlahAmbulan; $i++) {
                $prefix = strtoupper(substr(
                    preg_replace('/[^A-Za-z]/', '', $hospital->nama), 0, 3
                ));
                AmbulanceUnit::updateOrCreate(
                    [
                        'hospital_id'     => $hospital->id,
                        'nomor_kendaraan' => "AMB-{$prefix}-{$i}",
                    ],
                    [
                        'status' => 'tersedia',
                        'lat'    => $hospital->lat,
                        'lng'    => $hospital->lng,
                    ]
                );
            }
        }

        $this->command->info('Data rumah sakit & ambulans berhasil dibuat.');
    }
}