@extends('admin.layouts.app')
@section('title', 'Activity Log')
@section('page-title', 'Activity Log')
@section('page-subtitle', 'Rekam jejak aktivitas officer di sistem')
@section('sidebar-menu')
@include('admin.superadmin._sidebar')
@endsection

@section('content')

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari action atau keterangan..."
                   class="px-3 py-2 rounded-xl border border-gray-300 text-sm w-64
                          focus:outline-none focus:ring-2 focus:ring-red-500">
            <button type="submit"
                    class="px-4 py-2 bg-gray-800 text-white text-sm rounded-xl
                           hover:bg-gray-700 transition">
                Cari
            </button>
            <a href="{{ route('admin.superadmin.activity-logs.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-xl
                      hover:bg-gray-200 transition">
                Reset
            </a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Waktu</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Actor</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Action</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">Keterangan</th>
                    <th class="text-left px-5 py-3.5 text-xs text-gray-400 font-semibold uppercase">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3.5 text-xs text-gray-400 whitespace-nowrap">
                        {{ $log->created_at->format('d M Y, H:i:s') }}
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-sm font-medium text-gray-800">
                            {{ $log->actor?->nama ?? 'System' }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ class_basename($log->actor_type) }}
                        </p>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-semibold
                            {{ match($log->action) {
                                'login'  => 'bg-green-100 text-green-700',
                                'logout' => 'bg-gray-100 text-gray-600',
                                default  => 'bg-blue-100 text-blue-700'
                            } }}">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-500 max-w-xs truncate">
                        {{ $log->keterangan ?? '-' }}
                    </td>
                    <td class="px-5 py-3.5 text-xs font-mono text-gray-400">
                        {{ $log->ip_address ?? '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">
                        Tidak ada log aktivitas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection