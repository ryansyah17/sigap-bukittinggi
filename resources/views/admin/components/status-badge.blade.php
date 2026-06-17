@props(['status'])

@php
$config = match($status) {
    'masuk'        => ['bg-amber-100 text-amber-700 border-amber-200',   'Masuk'],
    'diverifikasi' => ['bg-blue-100 text-blue-700 border-blue-200',      'Diverifikasi'],
    'diproses'     => ['bg-purple-100 text-purple-700 border-purple-200','Diproses'],
    'selesai'      => ['bg-green-100 text-green-700 border-green-200',   'Selesai'],
    'ditolak'      => ['bg-red-100 text-red-700 border-red-200',         'Ditolak'],
    default        => ['bg-gray-100 text-gray-600 border-gray-200',      $status],
};
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $config[0] }}">
    {{ $config[1] }}
</span>