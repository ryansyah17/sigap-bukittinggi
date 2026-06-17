<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIGAP Bukittinggi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:  { DEFAULT: '#DC2626', dark: '#B91C1C', light: '#FEE2E2' },
                        sidebar:  '#1E293B',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-active { background-color: rgba(220,38,38,0.15); color: #DC2626; }
        .sidebar-active svg { color: #DC2626; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar"
        class="w-64 bg-sidebar flex flex-col flex-shrink-0 transition-transform duration-300 z-30">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
            <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002
                           6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6
                           11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0
                           11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-none">SIGAP</p>
                <p class="text-gray-400 text-xs">Bukittinggi</p>
            </div>
        </div>

        {{-- Instansi Badge --}}
        <div class="px-6 py-3 border-b border-white/10">
            <span class="inline-flex items-center gap-1.5 bg-white/10 text-gray-300 text-xs px-3 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span>
                {{ strtoupper($authOfficer->instansi) }}
            </span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            @php
                $dashboardRoute = match($authOfficer->instansi) {
                    'superadmin' => 'admin.superadmin.dashboard',
                    'pmi'        => 'admin.pmi.dashboard',
                    'rs', 'puskesmas' => 'admin.rs.dashboard',
                    'damkar'     => 'admin.damkar.dashboard',
                    'bpbd'       => 'admin.bpbd.dashboard',
                    default      => 'admin.dashboard',
                };
            @endphp
            
            <a href="{{ route($dashboardRoute) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm
                      {{ request()->routeIs($dashboardRoute) ? 'sidebar-active text-red-600' : 'text-gray-400 hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            @if(in_array($authOfficer->instansi, ['superadmin', 'rs', 'puskesmas', 'damkar', 'bpbd']))
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm
                          {{ request()->routeIs('admin.reports.*') ? 'sidebar-active text-red-600' : 'text-gray-400 hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2
                               2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0
                               12-2h2a2 2 0 012 2"/>
                    </svg>
                    Laporan Darurat
                </a>
            @endif

            @yield('sidebar-menu')
        </nav>

        {{-- User Info --}}
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition">
                <div class="w-8 h-8 bg-primary/30 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-bold">
                        {{ strtoupper(substr($authOfficer->nama, 0, 1)) }}
                    </span>
                </div>
                <div class="min-w-0">
                    <p class="text-white text-xs font-medium truncate">{{ $authOfficer->nama }}</p>
                    <p class="text-gray-400 text-xs truncate">{{ $authOfficer->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 text-gray-400
                           hover:text-red-400 hover:bg-white/5 rounded-xl transition text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3
                               3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400 mt-0.5">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                {{-- Tanggal & waktu --}}
                <span id="clock" class="text-sm text-gray-500 hidden md:block"></span>

                {{-- Notifikasi (placeholder) --}}
                <button class="relative p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002
                               6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6
                               8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6
                               0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-6">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl
                            px-4 py-3 mb-6 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl
                            px-4 py-3 mb-6 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    // Jam real-time
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleString('id-ID', {
            weekday: 'short', day: 'numeric', month: 'short',
            year: 'numeric', hour: '2-digit', minute: '2-digit'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>

@stack('scripts')

</body>
</html>