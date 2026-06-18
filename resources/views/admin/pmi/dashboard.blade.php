@extends('admin.layouts.app')
@section('title', 'Dashboard PMI')
@section('page-title', 'Dashboard PMI')
@section('page-subtitle', 'Kelola stok darah dan permintaan donor Bukittinggi')
@section('sidebar-menu')
@include('admin.pmi._sidebar')
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    @foreach([
        ['label'=>'Total Stok (Kantong)', 'value'=>$stats['total_stok'],       'color'=>'text-red-600',    'bg'=>'bg-red-50',    'icon'=>'🩸'],
        ['label'=>'Stok Kritis',           'value'=>$stats['stok_kritis'],      'color'=>'text-red-700',    'bg'=>'bg-red-100',   'icon'=>'⚠️'],
        ['label'=>'Stok Menipis',          'value'=>$stats['stok_menipis'],     'color'=>'text-amber-600',  'bg'=>'bg-amber-50',  'icon'=>'📉'],
        ['label'=>'Permintaan Menunggu',   'value'=>$stats['permintaan_masuk'], 'color'=>'text-purple-600', 'bg'=>'bg-purple-50', 'icon'=>'📋'],
        ['label'=>'Permintaan Hari Ini',   'value'=>$stats['permintaan_hari_ini'],'color'=>'text-blue-600', 'bg'=>'bg-blue-50',   'icon'=>'📅'],
        ['label'=>'Pendonor Aktif',        'value'=>$stats['total_donor'],      'color'=>'text-green-600',  'bg'=>'bg-green-50',  'icon'=>'👥'],
    ] as $s)
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
            <span class="text-xl">{{ $s['icon'] }}</span>
        </div>
        <p class="text-3xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Stok Darah Ringkas --}}
<div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm mb-6">
    <div class="flex items-center justify-between mb-5">
        <h3 class="font-semibold text-gray-700">Stok Darah Saat Ini</h3>
        <a href="{{ route('admin.pmi.blood-stock.index') }}"
           class="text-xs text-red-600 hover:underline font-medium">
            Kelola stok →
        </a>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($stocks as $golongan => $items)
        <div class="space-y-2">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                Golongan {{ $golongan }}
            </p>
            @foreach($items as $stock)
            <div class="flex items-center justify-between p-3 rounded-xl border
                {{ $stock->status === 'kritis'  ? 'bg-red-50 border-red-200' :
                   ($stock->status === 'menipis' ? 'bg-amber-50 border-amber-200'
                                                 : 'bg-gray-50 border-gray-200') }}">
                <span class="font-bold text-lg text-gray-800">
                    {{ $stock->golongan }}{{ $stock->rhesus }}
                </span>
                <div class="text-right">
                    <p class="font-bold text-gray-800">{{ $stock->jumlah_kantong }}</p>
                    <p class="text-xs {{ $stock->status === 'kritis'  ? 'text-red-600' :
                                        ($stock->status === 'menipis' ? 'text-amber-600'
                                                                      : 'text-green-600') }}">
                        {{ ucfirst($stock->status) }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Chart Permintaan --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h3 class="font-semibold text-gray-700 mb-4">Permintaan Darah 7 Hari Terakhir</h3>
        <canvas id="bloodChart" height="160"></canvas>
    </div>

    {{-- Permintaan Menunggu --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">Permintaan Menunggu</h3>
            <a href="{{ route('admin.pmi.blood-requests.index') }}"
               class="text-xs text-red-600 hover:underline">Lihat semua →</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($permintaanTerbaru as $req)
            <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center
                                justify-center flex-shrink-0">
                        <span class="text-red-700 font-bold text-sm">
                            {{ $req->golongan }}{{ $req->rhesus }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            {{ $req->nama_pasien }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $req->jumlah_kantong }} kantong ·
                            {{ $req->user->nama }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        {{ match($req->urgency) {
                            'kritis'   => 'bg-red-100 text-red-700',
                            'mendesak' => 'bg-amber-100 text-amber-700',
                            default    => 'bg-gray-100 text-gray-600',
                        } }}">
                        {{ ucfirst($req->urgency) }}
                    </span>
                    <a href="{{ route('admin.pmi.blood-requests.show', $req->id) }}"
                       class="text-xs text-blue-600 hover:underline">Proses</a>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-gray-400 text-sm">
                Tidak ada permintaan menunggu.
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('bloodChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Permintaan',
                data: @json($chartValues),
                borderColor: '#DC2626',
                backgroundColor: 'rgba(220,38,38,0.08)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#DC2626',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 },
                     grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush