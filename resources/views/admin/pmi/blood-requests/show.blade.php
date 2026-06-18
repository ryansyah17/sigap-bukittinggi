@extends('admin.layouts.app')
@section('title', 'Detail Permintaan Darah')
@section('page-title', 'Detail Permintaan Darah')
@section('page-subtitle', '#' . $bloodRequest->id . ' — ' . $bloodRequest->nama_pasien)
@section('sidebar-menu')
@include('admin.pmi._sidebar')
@endsection

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.pmi.blood-requests.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Detail Permintaan --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">

            {{-- Header --}}
            <div class="flex items-start gap-5 mb-6">
                <div class="w-20 h-20 bg-red-100 rounded-2xl flex items-center
                            justify-center flex-shrink-0">
                    <span class="text-2xl font-black text-red-700">
                        {{ $bloodRequest->golongan }}{{ $bloodRequest->rhesus }}
                    </span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        {{ $bloodRequest->nama_pasien }}
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Butuh {{ $bloodRequest->jumlah_kantong }} kantong darah
                        <strong>{{ $bloodRequest->golongan }}{{ $bloodRequest->rhesus }}</strong>
                    </p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            {{ match($bloodRequest->urgency) {
                                'kritis'   => 'bg-red-100 text-red-700',
                                'mendesak' => 'bg-amber-100 text-amber-700',
                                default    => 'bg-gray-100 text-gray-600',
                            } }}">
                            {{ ucfirst($bloodRequest->urgency) }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                            {{ match($bloodRequest->status) {
                                'menunggu'  => 'bg-amber-100 text-amber-700',
                                'diproses'  => 'bg-blue-100 text-blue-700',
                                'terpenuhi' => 'bg-green-100 text-green-700',
                                'ditolak'   => 'bg-red-100 text-red-600',
                                default     => 'bg-gray-100 text-gray-600',
                            } }}">
                            {{ ucfirst($bloodRequest->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">RS Tujuan</p>
                    <p class="font-medium text-gray-800">{{ $bloodRequest->rs_tujuan }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Waktu Permintaan</p>
                    <p class="font-medium text-gray-800">
                        {{ $bloodRequest->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
                @if($bloodRequest->alasan)
                <div class="col-span-2">
                    <p class="text-xs text-gray-400 mb-0.5">Alasan</p>
                    <p class="text-gray-700 bg-gray-50 rounded-xl p-3 text-sm">
                        {{ $bloodRequest->alasan }}
                    </p>
                </div>
                @endif
                @if($bloodRequest->catatan_pmi)
                <div class="col-span-2">
                    <p class="text-xs text-gray-400 mb-0.5">Catatan PMI</p>
                    <p class="text-gray-700 bg-blue-50 rounded-xl p-3 text-sm">
                        {{ $bloodRequest->catatan_pmi }}
                    </p>
                </div>
                @endif
            </div>
        </div>

        {{-- Stok Darah Tersedia --}}
        @if($stokTersedia)
        <div class="rounded-2xl border p-5
            {{ $stokTersedia->status === 'kritis'  ? 'bg-red-50 border-red-200' :
               ($stokTersedia->status === 'menipis' ? 'bg-amber-50 border-amber-200'
                                                    : 'bg-green-50 border-green-200') }}">
            <p class="text-sm font-semibold
                {{ $stokTersedia->status === 'kritis'  ? 'text-red-700' :
                   ($stokTersedia->status === 'menipis' ? 'text-amber-700' : 'text-green-700') }}
                mb-1">
                Stok {{ $bloodRequest->golongan }}{{ $bloodRequest->rhesus }} Saat Ini
            </p>
            <p class="text-3xl font-black
                {{ $stokTersedia->status === 'kritis' ? 'text-red-800' : 'text-gray-800' }}">
                {{ $stokTersedia->jumlah_kantong }}
                <span class="text-sm font-normal text-gray-500">kantong tersedia</span>
            </p>
            @if($stokTersedia->jumlah_kantong < $bloodRequest->jumlah_kantong)
            <p class="text-xs text-red-600 mt-2 font-medium">
                ⚠️ Stok tidak mencukupi permintaan (butuh {{ $bloodRequest->jumlah_kantong }} kantong)
            </p>
            @endif
        </div>
        @endif
    </div>

    {{-- Panel Aksi --}}
    <div class="space-y-5">

        {{-- Pelapor --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3 text-sm">Data Pemohon</h3>
            <div class="space-y-2 text-sm">
                <div>
                    <p class="text-xs text-gray-400">Nama</p>
                    <p class="font-medium text-gray-800">{{ $bloodRequest->user->nama }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Nomor HP</p>
                    <a href="tel:{{ $bloodRequest->user->nomor_hp }}"
                       class="text-blue-600 hover:underline">
                        {{ $bloodRequest->user->nomor_hp }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Kota</p>
                    <p class="text-gray-700 capitalize">
                        {{ str_replace('_', ' ', $bloodRequest->user->kota) }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Aksi Proses --}}
        @if(in_array($bloodRequest->status, ['menunggu', 'diproses']))
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-3">
            <h3 class="font-semibold text-gray-700 text-sm">Tindak Lanjut</h3>

            {{-- Proses --}}
            @if($bloodRequest->status === 'menunggu')
            <form method="POST"
                  action="{{ route('admin.pmi.blood-requests.proses', $bloodRequest->id) }}">
                @csrf
                <textarea name="catatan_pmi" rows="2"
                          placeholder="Catatan (opsional)..."
                          class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2
                                 resize-none"></textarea>
                <button type="submit"
                        class="w-full py-2.5 bg-blue-600 text-white text-sm font-semibold
                               rounded-xl hover:bg-blue-700 transition">
                    🔄 Mulai Proses
                </button>
            </form>
            @endif

            {{-- Penuhi --}}
            <form method="POST"
                  action="{{ route('admin.pmi.blood-requests.penuhi', $bloodRequest->id) }}">
                @csrf
                <textarea name="catatan_pmi" rows="2"
                          placeholder="Catatan pemenuhan (opsional)..."
                          class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-green-500 mb-2
                                 resize-none"></textarea>
                <button type="submit"
                        onclick="return confirm('Penuhi permintaan dan kurangi stok?')"
                        class="w-full py-2.5 bg-green-600 text-white text-sm font-semibold
                               rounded-xl hover:bg-green-700 transition">
                    ✅ Penuhi Permintaan
                </button>
            </form>

            {{-- Tolak --}}
            <div>
                <button onclick="document.getElementById('form-tolak').classList.toggle('hidden')"
                        class="w-full py-2.5 bg-red-50 text-red-600 text-sm font-medium
                               rounded-xl hover:bg-red-100 transition border border-red-200">
                    ✕ Tolak Permintaan
                </button>
                <div id="form-tolak" class="hidden mt-3">
                    <form method="POST"
                          action="{{ route('admin.pmi.blood-requests.tolak', $bloodRequest->id) }}">
                        @csrf
                        <textarea name="catatan_pmi" rows="3" required minlength="5"
                                  placeholder="Alasan penolakan..."
                                  class="w-full px-3 py-2 rounded-xl border border-gray-300
                                         text-sm focus:outline-none focus:ring-2
                                         focus:ring-red-500 mb-2 resize-none"></textarea>
                        <button type="submit"
                                class="w-full py-2 bg-red-600 text-white text-sm font-semibold
                                       rounded-xl hover:bg-red-700 transition">
                            Konfirmasi Tolak
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- Cari Donor Cocok --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <h3 class="font-semibold text-gray-700 text-sm mb-3">Cari Pendonor Cocok</h3>
            <a href="{{ route('admin.pmi.blood-donors.cocok',
                    ['golongan' => $bloodRequest->golongan, 'rhesus' => $bloodRequest->rhesus]) }}"
               class="w-full py-2.5 bg-red-600 text-white text-sm font-semibold
                      rounded-xl hover:bg-red-700 transition flex items-center
                      justify-center gap-2">
                🔍 Cari Donor {{ $bloodRequest->golongan }}{{ $bloodRequest->rhesus }}
            </a>
        </div>
    </div>
</div>

@endsection