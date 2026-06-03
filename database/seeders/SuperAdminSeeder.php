<?php

namespace Database\Seeders;

use App\Models\Officer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = Officer::updateOrCreate(
            ['email' => 'superadmin@sigap.id'],
            [
                'nama'      => 'Super Administrator',
                'email'     => 'superadmin@sigap.id',
                'password'  => Hash::make('Sigap@2025'),
                'instansi'  => 'superadmin',
                'jabatan'   => 'Super Administrator',
                'nomor_hp'  => '08000000000',
                'is_active' => true,
            ]
        );

        $superadmin->assignRole('superadmin');

        $this->command->info('Super admin dibuat: superadmin@sigap.id / Sigap@2025');
    }
}