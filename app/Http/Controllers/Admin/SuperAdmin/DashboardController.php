<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AmbulanceUnit;
use App\Models\BloodStock;
use App\Models\Disaster;
use App\Models\EmergencyReport;
use App\Models\FireUnit;
use App\Models\Officer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total_user'       => User::where('is_active', true)->count(),
            'total_officer'    => Officer::where('is_active', true)->count(),
            'laporan_hari_ini' => EmergencyReport::whereDate('created_at', today())->count(),
            'laporan_aktif'    => EmergencyReport::whereNotIn('status', ['selesai', 'ditolak'])->count(),
            'bencana_aktif'    => Disaster::where('status', 'aktif')->count(),
            'ambulans_siap'    => AmbulanceUnit::where('status', 'tersedia')->count(),
            'damkar_siap'      => FireUnit::where('status', 'tersedia')->count(),
        ];

        // Laporan 7 hari terakhir (untuk chart)
        $laporanChart = EmergencyReport::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date          = now()->subDays($i)->toDateString();
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartData[]   = $laporanChart[$date]->total ?? 0;
        }

        // Laporan per tipe
        $laporanPerTipe = EmergencyReport::select('tipe', DB::raw('COUNT(*) as total'))
            ->groupBy('tipe')
            ->pluck('total', 'tipe');

        // Laporan terbaru
        $laporanTerbaru = EmergencyReport::with('user')
            ->latest()
            ->limit(8)
            ->get();

        // Officer per instansi
        $officerPerInstansi = Officer::select('instansi', DB::raw('COUNT(*) as total'))
            ->groupBy('instansi')
            ->pluck('total', 'instansi');

        return view('admin.superadmin.dashboard', compact(
            'stats',
            'chartLabels',
            'chartData',
            'laporanPerTipe',
            'laporanTerbaru',
            'officerPerInstansi'
        ));
    }
}