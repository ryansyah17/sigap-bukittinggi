@extends('admin.layouts.app')

@section('title', 'Detail Laporan #' . $report->id)
@section('page-title', 'Detail Laporan #' . $report->id)
@section('page-subtitle', 'Informasi lengkap dan tindak lanjut laporan darurat')



@section('content')

<div class="mb-4">
    <a href="{{ route('admin.reports.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke daftar laporan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kolom Kiri: Info Laporan --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Header Laporan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @include('admin.components.tipe-badge', ['tipe' => $report->tipe])
                        @include('admin.components.status-badge', ['status' => $report->status])
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Laporan #{{ $report->id }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ $report->created_at->format('d M Y, H:i') }} WIB
                        · {{ $report->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Deskripsi</p>
                    <p class="text-gray-700 text-sm leading-relaxed">{{ $report->deskripsi }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Lokasi</p>
                        <p class="text-gray-700 text-sm">{{ $report->alamat_detail ?? '-' }}</p>
                        <p class="text-xs text-gray-400 capitalize mt-0.5">{{ $report->kota }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Koordinat</p>
                        <p class="text-gray-700 text-sm font-mono">
                            {{ $report->lat }}, {{ $report->lng }}
                        </p>
                    </div>
                </div>

                @if($report->catatan_petugas)
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Catatan Petugas</p>
                    <p class="text-gray-700 text-sm bg-gray-50 rounded-xl p-3">
                        {{ $report->catatan_petugas }}
                    </p>
                </div>
                @endif
            </div>
        </div>

        {{-- Foto Laporan --}}
        @if($report->foto && count($report->foto) > 0)
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-4">Foto Laporan</h3>
            <div class="grid grid-cols-3 gap-3">
                @foreach($report->foto as $fotoPath)
                <a href="{{ asset('storage/' . $fotoPath) }}" target="_blank">
                    <img src="{{ asset('storage/' . $fotoPath) }}"
                         alt="Foto laporan"
                         class="w-full h-32 object-cover rounded-xl border border-gray-200
                                hover:opacity-90 transition cursor-pointer">
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Peta Lokasi --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-4">Peta Lokasi</h3>
            <div id="map" class="w-full h-72 rounded-xl overflow-hidden border border-gray-200"></div>
        </div>

        {{-- Timeline Status --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-4">Timeline Penanganan</h3>
            <div class="space-y-3">
                @php
                $timeline = [
                    ['status' => 'masuk',        'label' => 'Laporan Diterima',     'time' => $report->created_at,  'done' => true],
                    ['status' => 'diverifikasi', 'label' => 'Diverifikasi Petugas', 'time' => $report->response_at, 'done' => in_array($report->status, ['diverifikasi','diproses','selesai'])],
                    ['status' => 'diproses',     'label' => 'Unit Dispatched',       'time' => $report->response_at, 'done' => in_array($report->status, ['diproses','selesai'])],
                    ['status' => 'selesai',      'label' => 'Selesai Ditangani',     'time' => $report->selesai_at,  'done' => $report->status === 'selesai'],
                ];
                @endphp

                @foreach($timeline as $item)
                <div class="flex items-start gap-3">
                    <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center mt-0.5
                        {{ $item['done'] ? 'bg-green-500' : 'bg-gray-200' }}">
                        @if($item['done'])
                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-medium {{ $item['done'] ? 'text-gray-800' : 'text-gray-400' }}">
                            {{ $item['label'] }}
                        </p>
                        @if($item['done'] && $item['time'])
                        <p class="text-xs text-gray-400">
                            {{ \Carbon\Carbon::parse($item['time'])->format('d M Y, H:i') }} WIB
                        </p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Kolom Kanan: Pelapor + Aksi --}}
    <div class="space-y-6">

        {{-- Info Pelapor --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-4">Data Pelapor</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-xs text-gray-400">Nama</p>
                    <p class="text-sm font-medium text-gray-800">{{ $report->user->nama }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Nomor HP</p>
                    <a href="tel:{{ $report->user->nomor_hp }}"
                       class="text-sm font-medium text-blue-600 hover:underline">
                        {{ $report->user->nomor_hp }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-gray-400">NIK</p>
                    <p class="text-sm text-gray-700 font-mono">{{ $report->user->nik }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Alamat</p>
                    <p class="text-sm text-gray-700">
                        {{ $report->user->alamat ?? '-' }},
                        {{ $report->user->kelurahan ?? '' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Unit yang Ditugaskan --}}
        @if($report->assignedUnit)
        <div class="bg-blue-50 rounded-2xl border border-blue-200 p-6">
            <h3 class="font-semibold text-blue-800 mb-3">Unit Ditugaskan</h3>
            <p class="text-sm font-medium text-blue-700">
                {{ $report->assignedUnit->nomor_kendaraan
                    ?? $report->assignedUnit->nama
                    ?? 'Unit #' . $report->assigned_unit_id }}
            </p>
            <p class="text-xs text-blue-500 mt-1">
                {{ class_basename($report->assigned_unit_type) }}
            </p>
        </div>
        @endif

        {{-- Panel Aksi --}}
        @if(!in_array($report->status, ['selesai', 'ditolak']))
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-4">Tindak Lanjut</h3>
            <div class="space-y-3">

                {{-- Dispatch Unit --}}
                @if($report->status === 'masuk' || $report->status === 'diverifikasi')
                @if(!empty($availableUnits))
                <form method="POST" action="{{ route('admin.reports.dispatch', $report->id) }}">
                    @csrf
                    <p class="text-xs text-gray-500 font-medium mb-2">Pilih Unit</p>

                    @foreach($availableUnits as $tipeUnit => $units)
                    @if($units->count() > 0)
                    <select name="unit_id" id="unit_id_{{ $tipeUnit }}"
                            onchange="setUnitType('{{ $tipeUnit === 'ambulans'
                                ? 'App\\\\Models\\\\AmbulanceUnit'
                                : 'App\\\\Models\\\\FireUnit' }}')"
                            class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-red-500 mb-2">
                        <option value="">-- Pilih {{ ucfirst($tipeUnit) }} --</option>
                        @foreach($units as $unit)
                        <option value="{{ $unit['id'] }}">{{ $unit['label'] }}</option>
                        @endforeach
                    </select>
                    @endif
                    @endforeach

                    <input type="hidden" name="unit_type" id="unit_type" value="">
                    <button type="submit"
                            class="w-full py-2.5 bg-blue-600 text-white text-sm font-semibold
                                   rounded-xl hover:bg-blue-700 transition">
                        🚨 Dispatch Unit
                    </button>
                </form>
                @else
                <p class="text-xs text-amber-600 bg-amber-50 rounded-xl p-3">
                    Tidak ada unit tersedia saat ini.
                </p>
                @endif
                @endif

                {{-- Tandai Selesai --}}
                @if($report->status === 'diproses')
                <form method="POST" action="{{ route('admin.reports.selesai', $report->id) }}">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Tandai laporan ini sebagai selesai?')"
                            class="w-full py-2.5 bg-green-600 text-white text-sm font-semibold
                                   rounded-xl hover:bg-green-700 transition">
                        ✅ Tandai Selesai
                    </button>
                </form>
                @endif

                {{-- Tolak Laporan --}}
                <div>
                    <button onclick="toggleTolak()"
                            class="w-full py-2.5 bg-red-50 text-red-600 text-sm font-medium
                                   rounded-xl hover:bg-red-100 transition border border-red-200">
                        ✕ Tolak Laporan
                    </button>

                    <div id="form-tolak" class="hidden mt-3">
                        <form method="POST" action="{{ route('admin.reports.tolak', $report->id) }}">
                            @csrf
                            <textarea name="catatan_petugas" rows="3"
                                      placeholder="Alasan penolakan..."
                                      required minlength="5"
                                      class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm
                                             focus:outline-none focus:ring-2 focus:ring-red-500 mb-2
                                             resize-none"></textarea>
                            <button type="submit"
                                    class="w-full py-2 bg-red-600 text-white text-sm font-semibold
                                           rounded-xl hover:bg-red-700 transition">
                                Konfirmasi Tolak
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @endif

        {{-- Rating (jika sudah selesai) --}}
        @if($report->status === 'selesai' && $report->rating)
        <div class="bg-green-50 rounded-2xl border border-green-200 p-5">
            <p class="text-xs font-semibold text-green-600 mb-2">Rating Masyarakat</p>
            <div class="flex items-center gap-1">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $report->rating ? 'text-amber-400' : 'text-gray-300' }}"
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07
                                 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588
                                 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921
                                 -.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175
                                 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07
                                 -3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38
                                 -1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @endfor
                <span class="text-sm font-medium text-gray-700 ml-1">
                    {{ $report->rating }}/5
                </span>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Inisialisasi peta OpenStreetMap
    const map = L.map('map').setView(
        [{{ $report->lat }}, {{ $report->lng }}], 16
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Marker lokasi laporan
    const icon = L.divIcon({
        html: `<div style="
            background:#DC2626;width:36px;height:36px;border-radius:50% 50% 50% 0;
            transform:rotate(-45deg);border:3px solid white;
            box-shadow:0 2px 8px rgba(0,0,0,0.3)">
        </div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 36],
        className: ''
    });

    L.marker([{{ $report->lat }}, {{ $report->lng }}], { icon })
        .addTo(map)
        .bindPopup(`
            <strong>{{ addslashes($report->alamat_detail ?? 'Lokasi Laporan') }}</strong><br>
            <span style="color:#6b7280;font-size:12px">
                {{ $report->lat }}, {{ $report->lng }}
            </span>
        `)
        .openPopup();

    function setUnitType(type) {
        document.getElementById('unit_type').value = type;
    }

    function toggleTolak() {
        const el = document.getElementById('form-tolak');
        el.classList.toggle('hidden');
    }
</script>
@endpush