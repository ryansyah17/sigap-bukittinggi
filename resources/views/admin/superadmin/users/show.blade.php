@extends('admin.layouts.app')
@section('title', 'Detail User — ' . $user->nama)
@section('page-title', 'Detail User')
@section('page-subtitle', $user->nama)
@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.superadmin.users.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke daftar user
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Utama --}}
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">

            {{-- Avatar --}}
            <div class="flex items-center gap-4 mb-5">
                <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="text-red-600 text-2xl font-bold">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-800">{{ $user->nama }}</h2>
                    <div class="flex items-center gap-2 mt-1">
                        @if($user->is_verified)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">
                                ✓ Verified
                            </span>
                        @endif
                        <span class="text-xs {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}
                                    px-2 py-0.5 rounded-full font-medium">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-400">NIK</span>
                    <span class="font-mono text-gray-700 text-xs">{{ $user->nik }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Nomor HP</span>
                    <a href="tel:{{ $user->nomor_hp }}"
                       class="text-blue-600 hover:underline">{{ $user->nomor_hp }}</a>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Kota</span>
                    <span class="text-gray-700 capitalize">
                        {{ str_replace('_', ' ', $user->kota) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Kecamatan</span>
                    <span class="text-gray-700">{{ $user->kecamatan ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Kelurahan</span>
                    <span class="text-gray-700">{{ $user->kelurahan ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">RT/RW</span>
                    <span class="text-gray-700">
                        {{ $user->rt ? $user->rt . '/' . $user->rw : '-' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Bergabung</span>
                    <span class="text-gray-700">
                        {{ $user->created_at->format('d M Y') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Login Terakhir</span>
                    <span class="text-gray-700">
                        {{ $user->last_login_at?->format('d M Y, H:i') ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Data Donor Darah --}}
        @if($user->bloodDonor)
        <div class="bg-red-50 rounded-2xl border border-red-200 p-5">
            <h3 class="font-semibold text-red-800 mb-3 text-sm">Data Donor Darah</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-red-600">Golongan Darah</span>
                    <span class="font-bold text-red-800 text-lg">
                        {{ $user->bloodDonor->golongan }}{{ $user->bloodDonor->rhesus }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-red-600">Status Donor</span>
                    <span class="font-medium {{ $user->bloodDonor->is_available ? 'text-green-600' : 'text-red-600' }}">
                        {{ $user->bloodDonor->is_available ? 'Siap Donor' : 'Tidak Tersedia' }}
                    </span>
                </div>
                @if($user->bloodDonor->terakhir_donor)
                <div class="flex justify-between">
                    <span class="text-red-600">Terakhir Donor</span>
                    <span class="text-red-800">
                        {{ $user->bloodDonor->terakhir_donor->format('d M Y') }}
                    </span>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Aksi --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-3">
            <h3 class="font-semibold text-gray-700 text-sm mb-3">Aksi</h3>

            <form method="POST"
                  action="{{ route('admin.superadmin.users.toggle', $user->id) }}">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 text-sm font-medium rounded-xl transition
                            {{ $user->is_active
                                ? 'bg-amber-100 text-amber-700 hover:bg-amber-200'
                                : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    {{ $user->is_active ? '⏸ Nonaktifkan Akun' : '▶ Aktifkan Akun' }}
                </button>
            </form>

            @unless($user->trashed())
            <form method="POST"
                  action="{{ route('admin.superadmin.users.destroy', $user->id) }}"
                  onsubmit="return confirm('Hapus user ini? Data tidak akan hilang permanen.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full py-2.5 bg-red-100 text-red-600 text-sm font-medium
                               rounded-xl hover:bg-red-200 transition">
                    🗑 Hapus User
                </button>
            </form>
            @endunless
        </div>
    </div>

    {{-- Kolom Kanan: Riwayat --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Statistik Singkat --}}
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm text-center">
                <p class="text-2xl font-bold text-gray-800">
                    {{ $user->emergencyReports->count() }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Total Laporan</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm text-center">
                <p class="text-2xl font-bold text-green-600">
                    {{ $user->emergencyReports->where('status', 'selesai')->count() }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Selesai</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm text-center">
                <p class="text-2xl font-bold text-blue-600">
                    {{ $user->bloodRequests->count() }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Request Darah</p>
            </div>
        </div>

        {{-- Riwayat Laporan --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Riwayat Laporan Darurat</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($user->emergencyReports->take(10) as $laporan)
                <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">
                            {{ match($laporan->tipe) {
                                'kebakaran'  => '🔥',
                                'banjir'     => '🌊',
                                'longsor'    => '⛰️',
                                'gempa'      => '🌍',
                                'kecelakaan' => '🚗',
                                'medis'      => '🏥',
                                default      => '📋',
                            } }}
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-800 capitalize">
                                {{ $laporan->tipe }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ $laporan->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @include('admin.components.status-badge', ['status' => $laporan->status])
                        <a href="{{ route('admin.reports.show', $laporan->id) }}"
                           class="text-xs text-blue-600 hover:underline">
                            Detail
                        </a>
                    </div>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-sm">
                    Belum ada laporan.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Riwayat Permintaan Darah --}}
        @if($user->bloodRequests->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Riwayat Permintaan Donor Darah</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($user->bloodRequests->take(5) as $req)
                <div class="px-5 py-3.5 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            {{ $req->nama_pasien }}
                            <span class="text-red-600 font-bold ml-1">
                                {{ $req->golongan }}{{ $req->rhesus }}
                            </span>
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $req->created_at->format('d M Y') }} ·
                            {{ $req->rs_tujuan }}
                        </p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ match($req->status) {
                            'terpenuhi' => 'bg-green-100 text-green-700',
                            'diproses'  => 'bg-blue-100 text-blue-700',
                            'ditolak'   => 'bg-red-100 text-red-600',
                            default     => 'bg-amber-100 text-amber-700',
                        } }}">
                        {{ ucfirst($req->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

@endsection