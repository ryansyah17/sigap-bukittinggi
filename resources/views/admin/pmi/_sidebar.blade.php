<a href="{{ route('admin.pmi.dashboard') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.pmi.dashboard') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2
               2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0
               011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
    </svg>
    Dashboard
</a>

<a href="{{ route('admin.pmi.blood-stock.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.pmi.blood-stock.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0
               00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0
               00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26
               1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414
               -3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
    </svg>
    Stok Darah
</a>

<a href="{{ route('admin.pmi.blood-requests.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.pmi.blood-requests.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2
               2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0
               012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
    </svg>
    Permintaan Donor
    @php $pending = \App\Models\BloodRequest::where('status','menunggu')->count(); @endphp
    @if($pending > 0)
        <span class="ml-auto bg-red-500 text-white text-xs rounded-full
                     w-5 h-5 flex items-center justify-center font-bold">
            {{ $pending > 9 ? '9+' : $pending }}
        </span>
    @endif
</a>

<a href="{{ route('admin.pmi.blood-donors.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.pmi.blood-donors.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656
               -.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7
               20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0
               019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
    </svg>
    Data Pendonor
</a>