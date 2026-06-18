@extends('admin.layouts.app')
@section('title', 'Kelola Officer')
@section('page-title', 'Kelola Officer')
@section('page-subtitle', 'Manajemen akun petugas per instansi')
@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')

<div class="flex justify-between items-center mb-6">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama atau email..."
               class="px-3 py-2 rounded-xl border border-gray-300 text-sm w-56
                      focus:outline-none focus:ring-2 focus:ring-red-500">
        <select name="instansi"
                class="px-3 py-2 rounded-xl border border-gray-300 text-sm
                       focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Semua Instansi</option>
            @foreach(['pmi','rs','puskesmas','damkar','bpbd','superadmin'] as $inst)
            <option value="{{ $inst }}" {{ request('instansi')===$inst?'selected':'' }}>
                {{ strtoupper($inst) }}
            </option>
            @endforeach
        </select>
        <button type="submit"
                class="px-4 py-2 bg-gray-800 text-white text-sm rounded-xl hover:bg-gray-700 transition">
            Filter
        </button>
    </form>
    <a href="{{ route('admin.superadmin.officers.create') }}"
       class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl
              hover:bg-red-700 transition flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Officer
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase">Nama</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase">Email</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase">Instansi</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase">Jabatan</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase">Status</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($officers as $officer)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-4 font-medium text-gray-800">{{ $officer->nama }}</td>
                <td class="px-5 py-4 text-gray-600">{{ $officer->email }}</td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ strtoupper($officer->instansi) }}
                    </span>
                </td>
                <td class="px-5 py-4 text-gray-500 text-xs">{{ $officer->jabatan ?? '-' }}</td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $officer->is_active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-red-100 text-red-600' }}">
                        {{ $officer->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.superadmin.officers.edit', $officer->id) }}"
                           class="px-3 py-1.5 bg-gray-100 text-gray-700 text-xs rounded-lg
                                  hover:bg-gray-200 transition">
                            Edit
                        </a>
                        <form method="POST"
                              action="{{ route('admin.superadmin.officers.toggle', $officer->id) }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 text-xs rounded-lg transition
                                        {{ $officer->is_active
                                            ? 'bg-amber-100 text-amber-700 hover:bg-amber-200'
                                            : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                {{ $officer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form method="POST"
                              action="{{ route('admin.superadmin.officers.destroy', $officer->id) }}"
                              onsubmit="return confirm('Hapus officer ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1.5 bg-red-100 text-red-600 text-xs
                                           rounded-lg hover:bg-red-200 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                    Tidak ada officer ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($officers->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $officers->links() }}
    </div>
    @endif
</div>
@endsection