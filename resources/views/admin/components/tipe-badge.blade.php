@props(['tipe'])

@php
$config = match($tipe) {
    'kebakaran'  => ['bg-red-100 text-red-700',       '🔥', 'Kebakaran'],
    'banjir'     => ['bg-blue-100 text-blue-700',     '🌊', 'Banjir'],
    'longsor'    => ['bg-amber-100 text-amber-700',   '⛰️', 'Longsor'],
    'gempa'      => ['bg-orange-100 text-orange-700', '🌍', 'Gempa'],
    'kecelakaan' => ['bg-yellow-100 text-yellow-700', '🚗', 'Kecelakaan'],
    'medis'      => ['bg-pink-100 text-pink-700',     '🏥', 'Darurat Medis'],
    default      => ['bg-gray-100 text-gray-600',     '📋', 'Lainnya'],
};
@endphp

<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $config[0] }}">
    {{ $config[1] }} {{ $config[2] }}
</span>