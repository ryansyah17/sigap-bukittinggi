<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SuperAdminSeeder::class,
            HospitalSeeder::class,
            FireStationSeeder::class,
            BloodStockSeeder::class,
            OfficerSeeder::class,
            DemoUserSeeder::class,
        ]);
    }
}