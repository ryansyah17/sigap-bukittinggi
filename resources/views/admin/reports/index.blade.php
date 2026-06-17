@extends('admin.layouts.app')

@section('title', 'Laporan Darurat')
@section('page-title', 'Laporan Darurat')
@section('page-subtitle', 'Kelola dan tindak lanjuti laporan masuk dari masyarakat')



@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label' => 'Total Laporan',  'value' => $stats['total'],    'color' => 'text-gray-800',   'bg' => 'bg-gray-50'],
        ['label' => 'Masuk',          'value' => $stats['masuk'],    'color' => 'text-amber-600',  'bg' => 'bg-amber-50'],
        ['label' => 'Diproses',       'value' => $stats['diproses'], 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
        ['label' => 'Selesai',        'value' => $stats['selesai'],  'color' => 'text-green-600',  'bg' => 'bg-green-50'],
    ] as $stat)
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-500 font-medium">{{ $stat['label'] }}</p>
        <p class="text-3xl font-bold {{ $stat['color'] }} mt-1">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-2xl border border-gray-200 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.reports.index') }}"
          class="flex flex-wrap gap-3 items-end">

        <div class="flex-1 min-w-[180px]">
            <label class="block text-xs text-gray-500 font-medium mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama pelapor, alamat..."
                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                          focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
        </div>

        <div class="w-36">
            <label class="block text-xs text-gray-500 font-medium mb-1">Status</label>
            <select name="status"
                    class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua</option>
                @foreach(['masuk','diverifikasi','diproses','selesai','ditolak'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="w-36">
            <label class="block text-xs text-gray-500 font-medium mb-1">Tipe</label>
            <select name="tipe"
                    class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua</option>
                @foreach(['kebakaran','banjir','longsor','gempa','kecelakaan','medis','lainnya'] as $t)
                    <option value="{{ $t }}" {{ request('tipe') === $t ? 'selected' : '' }}>
                        {{ ucfirst($t) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="w-40">
            <label class="block text-xs text-gray-500 font-medium mb-1">Kota</label>
            <select name="kota"
                    class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua</option>
                <option value="bukittinggi" {{ request('kota')==='bukittinggi' ? 'selected':'' }}>Bukittinggi</option>
                <option value="agam"        {{ request('kota')==='agam' ? 'selected':'' }}>Agam</option>
                <option value="padang_panjang" {{ request('kota')==='padang_panjang' ? 'selected':'' }}>Padang Panjang</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl
                           hover:bg-red-700 transition font-medium">
                Filter
            </button>
            <a href="{{ route('admin.reports.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl
                      hover:bg-gray-200 transition font-medium">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Tabel Laporan --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pelapor</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tipe</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Lokasi</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Waktu</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reports as $report)
                <tr class="hover:bg-gray-50 transition {{ $report->status === 'masuk' ? 'bg-amber-50/40' : '' }}">
                    <td class="px-5 py-4">
                        <span class="font-mono text-xs text-gray-400">#{{ $report->id }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-800">{{ $report->user->nama }}</p>
                        <p class="text-xs text-gray-400">{{ $report->user->nomor_hp }}</p>
                    </td>
                    <td class="px-5 py-4">
                        @include('admin.components.tipe-badge', ['tipe' => $report->tipe])
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-gray-700 text-xs max-w-[160px] truncate">
                            {{ $report->alamat_detail ?? '-' }}
                        </p>
                        <p class="text-xs text-gray-400 capitalize">{{ $report->kota }}</p>
                    </td>
                    <td class="px-5 py-4">
                        @include('admin.components.status-badge', ['status' => $report->status])
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-xs text-gray-500">
                            {{ $report->created_at->format('d M Y') }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $report->created_at->format('H:i') }}
                        </p>
                    </td>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.reports.show', $report->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-800
                                  text-white text-xs rounded-lg hover:bg-gray-700 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478
                                       0 8.268 2.943 9.542 7-1.274 4.057-5.064
                                       7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-16 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                                   002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2
                                   2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-sm">Tidak ada laporan ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($reports->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $reports->links() }}
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Auto-refresh setiap 30 detik jika ada laporan masuk
    setInterval(() => {
        const hasMasuk = {{ $stats['masuk'] > 0 ? 'true' : 'false' }};
        if (hasMasuk) window.location.reload();
    }, 30000);
</script>
@endpush