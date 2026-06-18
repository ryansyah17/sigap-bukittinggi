@extends('admin.layouts.app')
@section('title', 'Edit Officer')
@section('page-title', 'Edit Officer')
@section('page-subtitle', 'Ubah data petugas')
@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.superadmin.officers.update', $officer->id) }}"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $officer->nama) }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $officer->email) }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Instansi</label>
                    <select name="instansi" id="instansi" required
                             onchange="updateUnitOptions(this.value)"
                             class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                    focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">-- Pilih Instansi --</option>
                        @foreach(['pmi','rs','puskesmas','damkar','bpbd','superadmin'] as $inst)
                        <option value="{{ $inst }}" {{ old('instansi', $officer->instansi)===$inst?'selected':'' }}>
                            {{ strtoupper($inst) }}
                        </option>
                        @endforeach
                    </select>
                    @error('instansi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $officer->jabatan) }}"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div id="unit-section" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Unit</label>
                <select name="unit_id" id="unit_id"
                        class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                               focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Pilih Unit --</option>
                </select>
                <input type="hidden" name="unit_type" id="unit_type_input" value="{{ $officer->unit_type }}">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor HP</label>
                <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $officer->nomor_hp) }}"
                       class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-sm
                              focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2.5 bg-red-600 text-white text-sm font-semibold
                               rounded-xl hover:bg-red-700 transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.superadmin.officers.index') }}"
                   class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium
                          rounded-xl hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const hospitals    = @json($hospitals->map(fn($h) => ['id'=>$h->id, 'nama'=>$h->nama, 'tipe'=>$h->tipe]));
    const fireStations = @json($fireStations->map(fn($f) => ['id'=>$f->id, 'nama'=>$f->nama]));
    const selectedUnitId = "{{ $officer->unit_id }}";

    function updateUnitOptions(instansi, selectedId = null) {
        const section  = document.getElementById('unit-section');
        const select   = document.getElementById('unit_id');
        const typeInput= document.getElementById('unit_type_input');

        select.innerHTML = '<option value="">-- Pilih Unit --</option>';

        if (['rs','puskesmas'].includes(instansi)) {
            section.classList.remove('hidden');
            typeInput.value = 'App\\Models\\Hospital';
            const filtered = hospitals.filter(h => h.tipe === instansi);
            filtered.forEach(h => {
                const selectedAttr = (selectedId == h.id) ? 'selected' : '';
                select.innerHTML += `<option value="${h.id}" ${selectedAttr}>${h.nama}</option>`;
            });
        } else if (instansi === 'damkar') {
            section.classList.remove('hidden');
            typeInput.value = 'App\\Models\\FireStation';
            fireStations.forEach(f => {
                const selectedAttr = (selectedId == f.id) ? 'selected' : '';
                select.innerHTML += `<option value="${f.id}" ${selectedAttr}>${f.nama}</option>`;
            });
        } else {
            section.classList.add('hidden');
            typeInput.value = '';
        }
    }

    // Initialize unit options on load
    updateUnitOptions(document.getElementById('instansi').value, selectedUnitId);
</script>
@endpush
