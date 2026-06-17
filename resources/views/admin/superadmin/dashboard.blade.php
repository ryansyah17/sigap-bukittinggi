@extends('admin.layouts.app')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Super Admin Dashboard')
@section('page-subtitle', 'Kelola seluruh sistem SIGAP Bukittinggi')



@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Total Laporan Hari Ini</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">0</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Laporan Aktif</p>
        <p class="text-3xl font-bold text-primary mt-1">0</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Total User</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">0</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Bencana Aktif</p>
        <p class="text-3xl font-bold text-amber-500 mt-1">0</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
    <h3 class="font-semibold text-gray-700 mb-4">Sistem berjalan normal</h3>
    <p class="text-sm text-gray-500">Dashboard lengkap akan tersedia di fase berikutnya.</p>
</div>
@endsection