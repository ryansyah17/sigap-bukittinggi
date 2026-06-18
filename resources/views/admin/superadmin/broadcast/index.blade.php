@extends('admin.layouts.app')
@section('title', 'Broadcast Alert')
@section('page-title', 'Broadcast Alert')
@section('page-subtitle', 'Kirim notifikasi darurat ke masyarakat')
@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Form Broadcast --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-5">Kirim Broadcast</h3>
            <form method="POST" action="{{ route('admin.superadmin.broadcast.store') }}"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Judul</label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                           placeholder="Peringatan Bencana..."
                           maxlength="100" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Pesan</label>
                    <textarea name="pesan" rows="4" maxlength="500" required
                              placeholder="Isi pesan broadcast..."
                              class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-red-500 resize-none">{{ old('pesan') }}</textarea>
                    @error('pesan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Tipe</label>
                    <select name="tipe" required
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="bencana">⚠️ Bencana</option>
                        <option value="evakuasi">🚶 Evakuasi</option>
                        <option value="peringatan">🔔 Peringatan</option>
                        <option value="informasi">ℹ️ Informasi</option>
                    </select>
                    @error('tipe')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Area Tujuan</label>
                    <select name="area" required
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="semua">🌐 Semua Wilayah</option>
                        <option value="bukittinggi">Kota Bukittinggi</option>
                        <option value="agam">Kabupaten Agam</option>
                        <option value="padang_panjang">Kota Padang Panjang</option>
                    </select>
                    @error('area')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit"
                        onclick="return confirm('Kirim broadcast ke masyarakat?')"
                        class="w-full py-2.5 bg-red-600 text-white text-sm font-semibold
                               rounded-xl hover:bg-red-700 transition">
                    📢 Kirim Broadcast
                </button>
            </form>
        </div>
    </div>

    {{-- Riwayat Broadcast --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700">Riwayat Broadcast</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($alerts as $alert)
                <div class="px-6 py-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                                    {{ match($alert->tipe) {
                                        'bencana'   => 'bg-red-100 text-red-700',
                                        'evakuasi'  => 'bg-amber-100 text-amber-700',
                                        'peringatan'=> 'bg-orange-100 text-orange-700',
                                        default     => 'bg-blue-100 text-blue-700',
                                    } }}">
                                    {{ ucfirst($alert->tipe) }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    Area: {{ ucfirst(str_replace('_', ' ', $alert->area)) }}
                                </span>
                            </div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $alert->judul }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $alert->pesan }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-xs text-gray-400">
                                {{ $alert->sent_at->format('d M Y, H:i') }}
                            </p>
                            <p class="text-xs font-semibold text-green-600 mt-1">
                                {{ $alert->total_penerima }} penerima
                            </p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        Dikirim oleh: {{ $alert->sentBy?->nama ?? '-' }}
                    </p>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-gray-400 text-sm">
                    Belum ada broadcast terkirim.
                </div>
                @endforelse
            </div>
            @if($alerts->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $alerts->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection