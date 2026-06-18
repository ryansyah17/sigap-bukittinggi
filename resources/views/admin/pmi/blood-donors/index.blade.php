@extends('admin.layouts.app')
@section('title', 'Data Pendonor')
@section('page-title', 'Data Pendonor')
@section('page-subtitle', 'Daftar pendonor terdaftar di sistem')
@section('sidebar-menu')
@include('admin.pmi._sidebar')
@endsection

@section('content')

<div class="flex items-center justify-between mb-6">
    <div class="flex gap-3">
        <form method="GET" class="flex gap-3">
            <select name="golongan"
                    class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua Golongan</option>
                @foreach(['A','B','AB','O'] as $g)
                <option value="{{ $g }}" {{ request('golongan')===$g?'selected':'' }}>{{ $g }}</option>
                @endforeach
            </select>
            <select name="rhesus"
                    class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">+/-</option>
                <option value="+" {{ request('rhesus')==='+' ? 'selected':'' }}>Positif (+)</option>
                <option value="-" {{ request('rhesus')==='-' ? 'selected':'' }}>Negatif (-)</option>
            </select>
            <select name="available"
                    class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua</option>
                <option value="1" {{ request('available')==='1'?'selected':'' }}>Tersedia</option>
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl
                           hover:bg-red-700 transition font-medium">Filter</button>
            <a href="{{ route('admin.pmi.blood-donors.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl
                      hover:bg-gray-200 transition">Reset</a>
        </form>
    </div>
    <a href="{{ route('admin.pmi.blood-donors.cocok') }}"
       class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl
              hover:bg-red-700 transition flex items-center gap-2">
        🔍 Cari Donor Cocok
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Nama</th>
                <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">No HP</th>
                <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Golongan</th>
                <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Terakhir Donor</th>
                <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Bisa Donor</th>
                <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($donors as $donor)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-4 font-medium text-gray-800">{{ $donor->user->nama }}</td>
                <td class="px-5 py-4 text-gray-600">{{ $donor->user->nomor_hp }}</td>
                <td class="px-5 py-4">
                    <span class="text-xl font-black text-red-700">
                        {{ $donor->golongan }}{{ $donor->rhesus }}
                    </span>
                </td>
                <td class="px-5 py-4 text-gray-500 text-xs">
                    {{ $donor->terakhir_donor?->format('d M Y') ?? 'Belum pernah' }}
                </td>
                <td class="px-5 py-4">
                    @if($donor->bisaDonorLagi())
                        <span class="px-2.5 py-1 rounded-full text-xs bg-green-100 text-green-700 font-medium">
                            ✓ Siap
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs bg-gray-100 text-gray-500 font-medium">
                            Masa jeda
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $donor->is_available
                            ? 'bg-green-100 text-green-700'
                            : 'bg-gray-100 text-gray-500' }}">
                        {{ $donor->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                    Tidak ada pendonor ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($donors->hasPages())
    <div class="px-5 py-4 border-t">{{ $donors->links() }}</div>
    @endif
</div>
@endsection