<?php

namespace App\Http\Controllers\Admin\Pmi;

use App\Http\Controllers\Controller;
use App\Models\BloodDonor;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stok darah semua golongan
        $stocks = BloodStock::orderBy('golongan')
            ->orderBy('rhesus', 'desc')
            ->get()
            ->groupBy('golongan');

        // Statistik
        $stats = [
            'total_stok'       => BloodStock::sum('jumlah_kantong'),
            'stok_kritis'      => BloodStock::where('status', 'kritis')->count(),
            'stok_menipis'     => BloodStock::where('status', 'menipis')->count(),
            'permintaan_masuk' => BloodRequest::where('status', 'menunggu')->count(),
            'permintaan_hari_ini' => BloodRequest::whereDate('created_at', today())->count(),
            'total_donor'      => BloodDonor::where('is_available', true)->count(),
        ];

        // Permintaan terbaru
        $permintaanTerbaru = BloodRequest::with('user')
            ->whereIn('status', ['menunggu', 'diproses'])
            ->orderBy('urgency', 'desc')
            ->latest()
            ->limit(8)
            ->get();

        // Grafik permintaan 7 hari
        $chartData = BloodRequest::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date          = now()->subDays($i)->toDateString();
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartValues[] = $chartData[$date]->total ?? 0;
        }

        return view('admin.pmi.dashboard', compact(
            'stocks',
            'stats',
            'permintaanTerbaru',
            'chartLabels',
            'chartValues'
        ));
    }
}