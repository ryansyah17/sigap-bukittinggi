@extends('admin.layouts.app')
@section('title', 'Stok Darah')
@section('page-title', 'Kelola Stok Darah')
@section('page-subtitle', 'Update stok kantong darah PMI Bukittinggi')
@section('sidebar-menu')
@include('admin.pmi._sidebar')
@endsection

@section('content')

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($stocks as $stock)
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden
        {{ $stock->status === 'kritis'  ? 'border-red-300' :
           ($stock->status === 'menipis' ? 'border-amber-300' : 'border-gray-200') }}">

        {{-- Header --}}
        <div class="px-5 py-4 border-b
            {{ $stock->status === 'kritis'  ? 'bg-red-50 border-red-100' :
               ($stock->status === 'menipis' ? 'bg-amber-50 border-amber-100'
                                             : 'bg-gray-50 border-gray-100') }}">
            <div class="flex items-center justify-between">
                <span class="text-3xl font-black text-gray-800">
                    {{ $stock->golongan }}{{ $stock->rhesus }}
                </span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                    {{ $stock->status === 'kritis'  ? 'bg-red-200 text-red-800' :
                       ($stock->status === 'menipis' ? 'bg-amber-200 text-amber-800'
                                                     : 'bg-green-100 text-green-700') }}">
                    {{ ucfirst($stock->status) }}
                </span>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-2">
                {{ $stock->jumlah_kantong }}
                <span class="text-sm font-normal text-gray-400">kantong</span>
            </p>
        </div>

        {{-- Aksi --}}
        <div class="p-4 space-y-3">

            {{-- Tambah --}}
            <form method="POST"
                  action="{{ route('admin.pmi.blood-stock.tambah', $stock->id) }}">
                @csrf
                <div class="flex gap-2">
                    <input type="number" name="tambah" min="1" max="999"
                           placeholder="Jumlah"
                           class="flex-1 px-3 py-2 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-green-500 text-center">
                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white text-xs font-semibold
                                   rounded-xl hover:bg-green-700 transition">
                        + Tambah
                    </button>
                </div>
            </form>

            {{-- Kurangi --}}
            <form method="POST"
                  action="{{ route('admin.pmi.blood-stock.kurangi', $stock->id) }}">
                @csrf
                <div class="flex gap-2">
                    <input type="number" name="kurangi" min="1"
                           max="{{ $stock->jumlah_kantong }}"
                           placeholder="Jumlah"
                           class="flex-1 px-3 py-2 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-red-500 text-center">
                    <button type="submit"
                            class="px-4 py-2 bg-red-100 text-red-600 text-xs font-semibold
                                   rounded-xl hover:bg-red-200 transition">
                        − Kurangi
                    </button>
                </div>
            </form>

            {{-- Set Manual --}}
            <form method="POST"
                  action="{{ route('admin.pmi.blood-stock.update', $stock->id) }}"
                  class="border-t border-gray-100 pt-3">
                @csrf
                @method('PUT')
                <p class="text-xs text-gray-400 mb-2">Set manual:</p>
                <div class="flex gap-2">
                    <input type="number" name="jumlah_kantong" min="0" max="9999"
                           value="{{ $stock->jumlah_kantong }}"
                           class="flex-1 px-3 py-2 rounded-xl border border-gray-300 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 text-center">
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-xs font-semibold
                                   rounded-xl hover:bg-blue-700 transition">
                        Set
                    </button>
                </div>
            </form>

            <p class="text-xs text-gray-400 text-center">
                Update: {{ $stock->updated_at->diffForHumans() }}
            </p>
        </div>
    </div>
    @endforeach
</div>

@endsection