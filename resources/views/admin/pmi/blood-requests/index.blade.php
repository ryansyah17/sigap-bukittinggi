@extends('admin.layouts.app')
@section('title', 'Permintaan Donor Darah')
@section('page-title', 'Permintaan Donor Darah')
@section('page-subtitle', 'Proses permintaan darah dari masyarakat')
@section('sidebar-menu')
@include('admin.pmi._sidebar')
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([
        ['label'=>'Menunggu',  'value'=>$stats['menunggu'],  'color'=>'text-amber-600'],
        ['label'=>'Diproses',  'value'=>$stats['diproses'],  'color'=>'text-blue-600'],
        ['label'=>'Terpenuhi', 'value'=>$stats['terpenuhi'], 'color'=>'text-green-600'],
    ] as $s)
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-400">{{ $s['label'] }}</p>
        <p class="text-3xl font-bold {{ $s['color'] }} mt-1">{{ $s['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Filter --}}
<div class="bg-white rounded-2xl border border-gray-200 p-4 mb-5 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3">
        <select name="status"
                class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                       focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Semua Status</option>
            @foreach(['menunggu','diproses','terpenuhi','ditolak'] as $s)
            <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>
                {{ ucfirst($s) }}
            </option>
            @endforeach
        </select>
        <select name="golongan"
                class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                       focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Semua Golongan</option>
            @foreach(['A','B','AB','O'] as $g)
            <option value="{{ $g }}" {{ request('golongan')===$g?'selected':'' }}>
                {{ $g }}
            </option>
            @endforeach
        </select>
        <select name="urgency"
                class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                       focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Semua Urgency</option>
            <option value="kritis"   {{ request('urgency')==='kritis'?'selected':'' }}>🔴 Kritis</option>
            <option value="mendesak" {{ request('urgency')==='mendesak'?'selected':'' }}>🟡 Mendesak</option>
            <option value="normal"   {{ request('urgency')==='normal'?'selected':'' }}>🟢 Normal</option>
        </select>
        <button type="submit"
                class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl
                       hover:bg-red-700 transition font-medium">
            Filter
        </button>
        <a href="{{ route('admin.pmi.blood-requests.index') }}"
           class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl
                  hover:bg-gray-200 transition">
            Reset
        </a>
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Pasien</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Darah</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">RS Tujuan</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Urgency</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Waktu</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($requests as $req)
                <tr class="hover:bg-gray-50
                    {{ $req->urgency === 'kritis' ? 'bg-red-50/40' : '' }}">
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-800">{{ $req->nama_pasien }}</p>
                        <p class="text-xs text-gray-400">{{ $req->user->nama }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xl font-black text-red-700">
                            {{ $req->golongan }}{{ $req->rhesus }}
                        </span>
                        <p class="text-xs text-gray-400">{{ $req->jumlah_kantong }} kantong</p>
                    </td>
                    <td class="px-5 py-4 text-gray-700 text-xs">{{ $req->rs_tujuan }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ match($req->urgency) {
                                'kritis'   => 'bg-red-100 text-red-700',
                                'mendesak' => 'bg-amber-100 text-amber-700',
                                default    => 'bg-gray-100 text-gray-600',
                            } }}">
                            {{ ucfirst($req->urgency) }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ match($req->status) {
                                'menunggu'  => 'bg-amber-100 text-amber-700',
                                'diproses'  => 'bg-blue-100 text-blue-700',
                                'terpenuhi' => 'bg-green-100 text-green-700',
                                'ditolak'   => 'bg-red-100 text-red-700',
                                default     => 'bg-gray-100 text-gray-600',
                            } }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-xs text-gray-400">
                        {{ $req->created_at->diffForHumans() }}
                    </td>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.pmi.blood-requests.show', $req->id) }}"
                           class="px-3 py-1.5 bg-gray-800 text-white text-xs rounded-lg
                                  hover:bg-gray-700 transition">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">
                        Tidak ada permintaan ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div class="px-5 py-4 border-t">{{ $requests->links() }}</div>
    @endif
</div>

@endsection