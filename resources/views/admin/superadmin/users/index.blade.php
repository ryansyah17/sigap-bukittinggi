@extends('admin.layouts.app')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')
@section('page-subtitle', 'Manajemen akun masyarakat terdaftar')
@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-400 font-medium">Total User</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-400 font-medium">User Aktif</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['aktif'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-400 font-medium">Terverifikasi</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['terverifikasi'] }}</p>
    </div>
</div>

{{-- Filter --}}
<div class="bg-white rounded-2xl border border-gray-200 p-4 mb-6 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3 items-end">

        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs text-gray-500 font-medium mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama, NIK, atau nomor HP..."
                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                          focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>

        <div class="w-36">
            <label class="block text-xs text-gray-500 font-medium mb-1">Kota</label>
            <select name="kota"
                    class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua</option>
                <option value="bukittinggi"    {{ request('kota')==='bukittinggi'?'selected':'' }}>Bukittinggi</option>
                <option value="agam"           {{ request('kota')==='agam'?'selected':'' }}>Agam</option>
                <option value="padang_panjang" {{ request('kota')==='padang_panjang'?'selected':'' }}>Padang Panjang</option>
            </select>
        </div>

        <div class="w-32">
            <label class="block text-xs text-gray-500 font-medium mb-1">Status</label>
            <select name="status"
                    class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                           focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Semua</option>
                <option value="aktif"    {{ request('status')==='aktif'?'selected':'' }}>Aktif</option>
                <option value="nonaktif" {{ request('status')==='nonaktif'?'selected':'' }}>Nonaktif</option>
                <option value="hapus"    {{ request('status')==='hapus'?'selected':'' }}>Dihapus</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl
                           hover:bg-red-700 transition font-medium">
                Filter
            </button>
            <a href="{{ route('admin.superadmin.users.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl
                      hover:bg-gray-200 transition font-medium">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Tabel User --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Nama</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">NIK</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">No HP</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Kota</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Verifikasi</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 {{ $user->trashed() ? 'opacity-50' : '' }}">
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-800">{{ $user->nama }}</p>
                        <p class="text-xs text-gray-400">
                            Bergabung {{ $user->created_at->format('d M Y') }}
                        </p>
                    </td>
                    <td class="px-5 py-4 font-mono text-xs text-gray-600">
                        {{ $user->nik }}
                    </td>
                    <td class="px-5 py-4 text-gray-700">
                        {{ $user->nomor_hp }}
                    </td>
                    <td class="px-5 py-4 capitalize text-gray-600 text-xs">
                        {{ str_replace('_', ' ', $user->kota) }}
                    </td>
                    <td class="px-5 py-4">
                        @if($user->is_verified)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full
                                         text-xs font-medium bg-green-100 text-green-700">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Verified
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                         bg-gray-100 text-gray-500">
                                Belum
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if($user->trashed())
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                         bg-red-100 text-red-600">
                                Dihapus
                            </span>
                        @elseif($user->is_active)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                         bg-green-100 text-green-700">
                                Aktif
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                         bg-amber-100 text-amber-600">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">

                            {{-- Lihat Detail --}}
                            <a href="{{ route('admin.superadmin.users.show', $user->id) }}"
                               class="px-3 py-1.5 bg-gray-100 text-gray-700 text-xs
                                      rounded-lg hover:bg-gray-200 transition">
                                Detail
                            </a>

                            @if($user->trashed())
                                {{-- Pulihkan --}}
                                <form method="POST"
                                      action="{{ route('admin.superadmin.users.restore', $user->id) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-green-100 text-green-700
                                                   text-xs rounded-lg hover:bg-green-200 transition">
                                        Pulihkan
                                    </button>
                                </form>
                            @else
                                {{-- Toggle Aktif --}}
                                <form method="POST"
                                      action="{{ route('admin.superadmin.users.toggle', $user->id) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs rounded-lg transition
                                                {{ $user->is_active
                                                    ? 'bg-amber-100 text-amber-700 hover:bg-amber-200'
                                                    : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                {{-- Hapus --}}
                                <form method="POST"
                                      action="{{ route('admin.superadmin.users.destroy', $user->id) }}"
                                      onsubmit="return confirm('Hapus user {{ addslashes($user->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-red-100 text-red-600 text-xs
                                                   rounded-lg hover:bg-red-200 transition">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-16 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0
                                   0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0
                                   11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <p class="text-sm">Tidak ada user ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
    @endif
</div>

@endsection