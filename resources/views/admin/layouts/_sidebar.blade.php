@php
    $dashboardRoute = match($authOfficer->instansi) {
        'superadmin' => 'admin.superadmin.dashboard',
        'pmi'        => 'admin.pmi.dashboard',
        'rs', 'puskesmas' => 'admin.rs.dashboard',
        'damkar'     => 'admin.damkar.dashboard',
        'bpbd'       => 'admin.bpbd.dashboard',
        default      => '#',
    };
@endphp

<a href="{{ $dashboardRoute !== '#' ? route($dashboardRoute) : '#' }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.superadmin.dashboard') || request()->routeIs('admin.pmi.dashboard') || request()->routeIs('admin.rs.dashboard') || request()->routeIs('admin.damkar.dashboard') || request()->routeIs('admin.bpbd.dashboard') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2
               2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0
               011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
    </svg>
    Dashboard
</a>

@if(in_array($authOfficer->instansi, ['superadmin', 'rs', 'puskesmas', 'damkar', 'bpbd']))
<a href="{{ route('admin.reports.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.reports.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2
               2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2
               2 0 012-2h2a2 2 0 012 2"/>
    </svg>
    Laporan Darurat
</a>
@endif

@if($authOfficer->instansi === 'superadmin')
<a href="{{ route('admin.superadmin.officers.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.superadmin.officers.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283
               -.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283
               .356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
    </svg>
    Kelola Officer
</a>

<a href="{{ route('admin.superadmin.users.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.superadmin.users.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0
               0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
    </svg>
    Kelola User
</a>

<a href="{{ route('admin.superadmin.broadcast.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.superadmin.broadcast.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18
               13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1
               0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988
               3.988 0 01-1.564-.317z"/>
    </svg>
    Broadcast Alert
</a>

<a href="{{ route('admin.superadmin.activity-logs.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-300
          hover:bg-white/5 transition text-sm
          {{ request()->routeIs('admin.superadmin.activity-logs.*') ? 'sidebar-active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0
               012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0
               01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    Activity Log
</a>
@endif
