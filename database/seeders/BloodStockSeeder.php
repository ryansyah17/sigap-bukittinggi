<?php

namespace Database\Seeders;

use App\Models\BloodStock;
use Illuminate\Database\Seeder;

class BloodStockSeeder extends Seeder
{
    public function run(): void
    {
        $golongan = ['A', 'B', 'AB', 'O'];
        $rhesus   = ['+', '-'];

        $stokAwal = [
            'A+'  => 15, 'A-'  => 4,
            'B+'  => 18, 'B-'  => 3,
            'AB+' => 8,  'AB-' => 2,
            'O+'  => 22, 'O-'  => 6,
        ];

        foreach ($golongan as $g) {
            foreach ($rhesus as $r) {
                $key    = $g . $r;
                $jumlah = $stokAwal[$key] ?? 0;

                $status = 'aman';
                if ($jumlah === 0)     $status = 'kritis';
                elseif ($jumlah <= 5)  $status = 'menipis';

                BloodStock::updateOrCreate(
                    [
                        'golongan' => $g,
                        'rhesus'   => $r,
                    ],
                    [
                        'jumlah_kantong' => $jumlah,
                        'status'         => $status,
                    ]
                );
            }
        }

        $this->command->info('Stok darah awal berhasil dibuat (8 golongan).');
    }
}