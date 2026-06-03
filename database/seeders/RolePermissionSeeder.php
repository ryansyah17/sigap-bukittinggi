<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [
            // Laporan darurat
            'laporan.lihat',
            'laporan.verifikasi',
            'laporan.dispatch',
            'laporan.selesai',
            'laporan.hapus',

            // Donor darah
            'darah.lihat',
            'darah.kelola_stok',
            'darah.proses_permintaan',
            'darah.kelola_donor',

            // Ambulans
            'ambulans.lihat',
            'ambulans.kelola',
            'ambulans.update_lokasi',

            // Pemadam
            'damkar.lihat',
            'damkar.kelola',
            'damkar.update_lokasi',

            // Bencana
            'bencana.lihat',
            'bencana.kelola',
            'bencana.declare',
            'bencana.update',

            // Bantuan
            'bantuan.lihat',
            'bantuan.kelola_stok',
            'bantuan.dispatch',
            'bantuan.konfirmasi',

            // Pengungsian
            'pengungsian.lihat',
            'pengungsian.kelola',

            // Broadcast
            'broadcast.kirim',

            // User management
            'user.lihat',
            'user.kelola',
            'officer.lihat',
            'officer.kelola',

            // Dashboard
            'dashboard.statistik',
            'dashboard.laporan_rekap',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'officer']
            );
        }

        // Role: superadmin — semua akses
        $superadmin = Role::firstOrCreate(
            ['name' => 'superadmin', 'guard_name' => 'officer']
        );
        $superadmin->givePermissionTo(Permission::all());

        // Role: pmi — kelola donor darah
        $pmi = Role::firstOrCreate(
            ['name' => 'pmi', 'guard_name' => 'officer']
        );
        $pmi->givePermissionTo([
            'laporan.lihat',
            'darah.lihat',
            'darah.kelola_stok',
            'darah.proses_permintaan',
            'darah.kelola_donor',
            'dashboard.statistik',
        ]);

        // Role: rs — kelola ambulans & laporan medis
        $rs = Role::firstOrCreate(
            ['name' => 'rs', 'guard_name' => 'officer']
        );
        $rs->givePermissionTo([
            'laporan.lihat',
            'laporan.verifikasi',
            'laporan.dispatch',
            'laporan.selesai',
            'ambulans.lihat',
            'ambulans.kelola',
            'ambulans.update_lokasi',
            'dashboard.statistik',
        ]);

        // Role: puskesmas — sama seperti rs
        $puskesmas = Role::firstOrCreate(
            ['name' => 'puskesmas', 'guard_name' => 'officer']
        );
        $puskesmas->givePermissionTo([
            'laporan.lihat',
            'laporan.verifikasi',
            'laporan.dispatch',
            'laporan.selesai',
            'ambulans.lihat',
            'ambulans.kelola',
            'ambulans.update_lokasi',
            'dashboard.statistik',
        ]);

        // Role: damkar — kelola unit pemadam
        $damkar = Role::firstOrCreate(
            ['name' => 'damkar', 'guard_name' => 'officer']
        );
        $damkar->givePermissionTo([
            'laporan.lihat',
            'laporan.verifikasi',
            'laporan.dispatch',
            'laporan.selesai',
            'damkar.lihat',
            'damkar.kelola',
            'damkar.update_lokasi',
            'dashboard.statistik',
        ]);

        // Role: bpbd — kelola bencana & distribusi bantuan
        $bpbd = Role::firstOrCreate(
            ['name' => 'bpbd', 'guard_name' => 'officer']
        );
        $bpbd->givePermissionTo([
            'laporan.lihat',
            'laporan.verifikasi',
            'bencana.lihat',
            'bencana.kelola',
            'bencana.declare',
            'bencana.update',
            'bantuan.lihat',
            'bantuan.kelola_stok',
            'bantuan.dispatch',
            'bantuan.konfirmasi',
            'pengungsian.lihat',
            'pengungsian.kelola',
            'broadcast.kirim',
            'dashboard.statistik',
            'dashboard.laporan_rekap',
        ]);

        $this->command->info('Role & permission berhasil dibuat.');
    }
}