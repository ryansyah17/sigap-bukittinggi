@extends('admin.layouts.app')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Super Admin Dashboard')
@section('page-subtitle', 'Ringkasan sistem SIGAP Bukittinggi')

@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')

{{-- Stats Utama --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label'=>'Total User Aktif',    'value'=>$stats['total_user'],       'color'=>'text-blue-600',   'icon'=>'👥'],
        ['label'=>'Total Officer',        'value'=>$stats['total_officer'],    'color'=>'text-purple-600', 'icon'=>'🪪'],
        ['label'=>'Laporan Hari Ini',     'value'=>$stats['laporan_hari_ini'], 'color'=>'text-amber-600',  'icon'=>'📋'],
        ['label'=>'Bencana Aktif',        'value'=>$stats['bencana_aktif'],    'color'=>'text-red-600',    'icon'=>'⚠️'],
    ] as $s)
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">{{ $s['label'] }}</p>
            <span class="text-xl">{{ $s['icon'] }}</span>
        </div>
        <p class="text-3xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Unit Siap --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">🚑</div>
        <div>
            <p class="text-xs text-gray-400">Ambulans Siap</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['ambulans_siap'] }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-2xl">🚒</div>
        <div>
            <p class="text-xs text-gray-400">Unit Damkar Siap</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['damkar_siap'] }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Chart Laporan 7 Hari --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h3 class="font-semibold text-gray-700 mb-4">Laporan 7 Hari Terakhir</h3>
        <canvas id="laporanChart" height="120"></canvas>
    </div>

    {{-- Laporan Per Tipe --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h3 class="font-semibold text-gray-700 mb-4">Laporan Per Tipe</h3>
        <div class="space-y-3">
            @foreach([
                ['key'=>'kebakaran',  'label'=>'🔥 Kebakaran',      'color'=>'bg-red-500'],
                ['key'=>'banjir',     'label'=>'🌊 Banjir',         'color'=>'bg-blue-500'],
                ['key'=>'longsor',    'label'=>'⛰️ Longsor',         'color'=>'bg-amber-500'],
                ['key'=>'gempa',      'label'=>'🌍 Gempa',           'color'=>'bg-orange-500'],
                ['key'=>'kecelakaan', 'label'=>'🚗 Kecelakaan',      'color'=>'bg-yellow-500'],
                ['key'=>'medis',      'label'=>'🏥 Darurat Medis',   'color'=>'bg-pink-500'],
                ['key'=>'lainnya',    'label'=>'📋 Lainnya',         'color'=>'bg-gray-400'],
            ] as $item)
            @php $total = $laporanPerTipe[$item['key']] ?? 0; @endphp
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-600 w-28 flex-shrink-0">{{ $item['label'] }}</span>
                <div class="flex-1 bg-gray-100 rounded-full h-2">
                    @php
                        $max = $laporanPerTipe->max() ?: 1;
                        $pct = $total > 0 ? round(($total / $max) * 100) : 0;
                    @endphp
                    <div class="{{ $item['color'] }} h-2 rounded-full transition-all"
                         style="width: {{ $pct }}%"></div>
                </div>
                <span class="text-xs font-semibold text-gray-700 w-6 text-right">{{ $total }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Laporan Terbaru --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-700">Laporan Terbaru</h3>
        <a href="{{ route('admin.reports.index') }}"
           class="text-xs text-red-600 hover:underline font-medium">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold">ID</th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold">Pelapor</th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold">Tipe</th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($laporanTerbaru as $laporan)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-400">#{{ $laporan->id }}</td>
                    <td class="px-5 py-3 text-gray-700 font-medium">{{ $laporan->user->nama }}</td>
                    <td class="px-5 py-3">
                        @include('admin.components.tipe-badge', ['tipe' => $laporan->tipe])
                    </td>
                    <td class="px-5 py-3">
                        @include('admin.components.status-badge', ['status' => $laporan->status])
                    </td>
                    <td class="px-5 py-3 text-xs text-gray-400">
                        {{ $laporan->created_at->diffForHumans() }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-400 text-sm">
                        Belum ada laporan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('laporanChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Jumlah Laporan',
                data: @json($chartData),
                backgroundColor: 'rgba(220,38,38,0.15)',
                borderColor: '#DC2626',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush