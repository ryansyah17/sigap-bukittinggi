@extends('admin.layouts.app')
@section('title', 'Cari Donor Cocok')
@section('page-title', 'Cari Donor Cocok')
@section('page-subtitle', 'Temukan pendonor yang sesuai golongan darah')
@section('sidebar-menu')
@include('admin.pmi._sidebar')
@endsection

@section('content')

{{-- Form Cari --}}
<div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm mb-6">
    <h3 class="font-semibold text-gray-700 mb-4">Pilih Golongan Darah yang Dicari</h3>
    <form method="GET" action="{{ route('admin.pmi.blood-donors.cocok') }}"
          class="flex flex-wrap gap-4 items-end">

        <input type="hidden" name="golongan" id="golongan-input" value="{{ request('golongan') }}">
        <input type="hidden" name="rhesus" id="rhesus-input" value="{{ request('rhesus') }}">

        <div>
            <label class="block text-xs text-gray-500 mb-1.5 font-medium">
                Golongan Darah
            </label>
            <div class="flex gap-2">
                @foreach(['A','B','AB','O'] as $g)
                <button type="button"
                        onclick="document.getElementById('golongan-input').value = '{{ $g }}'; this.form.submit();"
                        class="w-14 h-14 rounded-xl border-2 text-lg font-black transition
                            {{ request('golongan') === $g
                                ? 'border-red-500 bg-red-50 text-red-700'
                                : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-red-300 hover:bg-red-50' }}">
                    {{ $g }}
                </button>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1.5 font-medium">
                Rhesus
            </label>
            <div class="flex gap-2">
                <button type="button"
                        onclick="document.getElementById('rhesus-input').value = '+'; this.form.submit();"
                        class="px-5 py-3 rounded-xl border-2 font-bold text-sm transition
                            {{ request('rhesus') === '+'
                                ? 'border-green-500 bg-green-50 text-green-700'
                                : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-green-300' }}">
                    Positif (+)
                </button>
                <button type="button"
                        onclick="document.getElementById('rhesus-input').value = '-'; this.form.submit();"
                        class="px-5 py-3 rounded-xl border-2 font-bold text-sm transition
                            {{ request('rhesus') === '-'
                                ? 'border-blue-500 bg-blue-50 text-blue-700'
                                : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-blue-300' }}">
                    Negatif (−)
                </button>
            </div>
        </div>

    </form>
</div>

{{-- Shortcut: klik cepat per golongan --}}
<div class="grid grid-cols-4 lg:grid-cols-8 gap-3 mb-6">
    @foreach(['A','B','AB','O'] as $g)
        @foreach(['+','-'] as $r)
        <a href="{{ route('admin.pmi.blood-donors.cocok', ['golongan' => $g, 'rhesus' => $r]) }}"
           class="flex flex-col items-center py-3 px-2 rounded-xl border-2 transition text-center
               {{ request('golongan') === $g && request('rhesus') === $r
                   ? 'border-red-500 bg-red-50'
                   : 'border-gray-200 bg-white hover:border-red-300 hover:bg-red-50' }}">
            <span class="font-black text-xl
                {{ request('golongan') === $g && request('rhesus') === $r
                    ? 'text-red-700' : 'text-gray-700' }}">
                {{ $g }}{{ $r }}
            </span>
            @php
                $stokItem = \App\Models\BloodStock::where('golongan', $g)
                    ->where('rhesus', $r)->first();
            @endphp
            <span class="text-xs mt-1 font-semibold
                {{ $stokItem?->status === 'kritis'  ? 'text-red-600' :
                   ($stokItem?->status === 'menipis' ? 'text-amber-600' : 'text-green-600') }}">
                {{ $stokItem?->jumlah_kantong ?? 0 }} 🩸
            </span>
        </a>
        @endforeach
    @endforeach
</div>

{{-- Hasil Pencarian --}}
@if($searched)

    {{-- Info Stok --}}
    @if($stok)
    <div class="rounded-2xl border p-4 mb-5 flex items-center gap-4
        {{ $stok->status === 'kritis'  ? 'bg-red-50 border-red-200' :
           ($stok->status === 'menipis' ? 'bg-amber-50 border-amber-200'
                                        : 'bg-green-50 border-green-200') }}">
        <div class="w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0
            {{ $stok->status === 'kritis'  ? 'bg-red-200' :
               ($stok->status === 'menipis' ? 'bg-amber-200' : 'bg-green-200') }}">
            <span class="font-black text-xl
                {{ $stok->status === 'kritis' ? 'text-red-800' : 'text-gray-800' }}">
                {{ $stok->golongan }}{{ $stok->rhesus }}
            </span>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-800">
                Stok PMI: {{ $stok->jumlah_kantong }} kantong
            </p>
            <p class="text-xs font-medium mt-0.5
                {{ $stok->status === 'kritis'  ? 'text-red-600' :
                   ($stok->status === 'menipis' ? 'text-amber-600' : 'text-green-600') }}">
                Status: {{ ucfirst($stok->status) }}
            </p>
        </div>
        <div class="ml-auto text-right">
            <p class="text-xs text-gray-400">Terakhir update</p>
            <p class="text-xs font-medium text-gray-600">
                {{ $stok->updated_at->diffForHumans() }}
            </p>
        </div>
    </div>
    @endif

    {{-- Hasil Donor --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-gray-700">
                    Pendonor
                    <span class="text-red-600 font-black">
                        {{ request('golongan') }}{{ request('rhesus') }}
                    </span>
                    yang Siap Donor
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Ditemukan {{ $donors->count() }} pendonor tersedia
                </p>
            </div>

            @if($donors->count() > 0)
            <button onclick="document.getElementById('form-hubungi').classList.toggle('hidden')"
                    class="px-4 py-2 bg-red-600 text-white text-xs font-semibold
                           rounded-xl hover:bg-red-700 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002
                           6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388
                           6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3
                           0 11-6 0v-1m6 0H9"/>
                </svg>
                Hubungi Semua ({{ $donors->count() }})
            </button>
            @endif
        </div>

        {{-- Form Hubungi Semua --}}
        <div id="form-hubungi" class="hidden px-6 py-4 bg-red-50 border-b border-red-100">
            <p class="text-xs text-red-700 font-medium mb-2">
                Kirim notifikasi push ke {{ $donors->count() }} pendonor sekaligus:
            </p>
            <form method="POST" action="{{ route('admin.pmi.blood-donors.hubungi') }}">
                @csrf
                @foreach($donors as $d)
                    <input type="hidden" name="donor_ids[]" value="{{ $d->id }}">
                @endforeach
                <div class="flex gap-3">
                    <textarea name="pesan" rows="2" required minlength="10"
                              placeholder="Contoh: Stok darah {{ request('golongan') }}{{ request('rhesus') }} kritis. Kami membutuhkan donor segera. Hubungi PMI Bukittinggi di 0752-21xxx atau datang langsung."
                              class="flex-1 px-3 py-2 rounded-xl border border-red-300 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-red-500
                                     resize-none bg-white"></textarea>
                    <button type="submit"
                            onclick="return confirm('Kirim notifikasi ke {{ $donors->count() }} pendonor?')"
                            class="px-5 bg-red-600 text-white text-sm font-semibold
                                   rounded-xl hover:bg-red-700 transition whitespace-nowrap">
                        📱 Kirim Notif
                    </button>
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        @if($donors->count() > 0)
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold uppercase">
                        Nama
                    </th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold uppercase">
                        No HP
                    </th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold uppercase">
                        Terakhir Donor
                    </th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold uppercase">
                        Alamat
                    </th>
                    <th class="text-left px-5 py-3 text-xs text-gray-400 font-semibold uppercase">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($donors as $donor)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3.5">
                        <p class="font-medium text-gray-800">{{ $donor->user->nama }}</p>
                        <p class="text-xs text-gray-400">NIK: {{ $donor->user->nik }}</p>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="tel:{{ $donor->user->nomor_hp }}"
                           class="text-blue-600 hover:underline font-medium">
                            {{ $donor->user->nomor_hp }}
                        </a>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-500">
                        @if($donor->terakhir_donor)
                            {{ $donor->terakhir_donor->format('d M Y') }}
                            <span class="text-green-600 block font-medium">
                                ({{ $donor->terakhir_donor->diffForHumans() }})
                            </span>
                        @else
                            <span class="text-green-600 font-medium">Belum pernah donor</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-500">
                        {{ $donor->user->kelurahan ?? '-' }}
                        @if($donor->user->kecamatan)
                            <span class="block text-gray-400">
                                {{ $donor->user->kecamatan }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="tel:{{ $donor->user->nomor_hp }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100
                                  text-green-700 text-xs font-medium rounded-lg
                                  hover:bg-green-200 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498
                                       4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042
                                       11.042 0 005.516 5.516l1.13-2.257a1 1 0
                                       011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2
                                       2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Hubungi
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @else

        {{-- Tidak ada donor --}}
        <div class="px-6 py-16 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center
                        justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21
                           12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium">
                Tidak ada pendonor
                <span class="text-red-600 font-black">
                    {{ request('golongan') }}{{ request('rhesus') }}
                </span>
                yang tersedia saat ini.
            </p>
            <p class="text-gray-400 text-sm mt-1">
                Semua pendonor cocok mungkin sedang dalam masa jeda donor (3 bulan)
                atau belum mendaftar.
            </p>
        </div>

        @endif
    </div>

@else

{{-- Belum pilih golongan --}}
<div class="bg-white rounded-2xl border border-gray-200 p-16 shadow-sm text-center">
    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center
                justify-center mx-auto mb-5">
        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0
                   00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0
                   00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26
                   1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414
                   -3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
        </svg>
    </div>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">Cari Pendonor Cocok</h3>
    <p class="text-gray-400 text-sm max-w-sm mx-auto">
        Pilih golongan darah dan rhesus di atas, atau klik salah satu
        shortcut golongan darah untuk langsung mencari pendonor yang tersedia.
    </p>
</div>

@endif

@endsection