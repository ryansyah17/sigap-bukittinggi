<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('actor')
            ->when($request->search, fn($q) =>
                $q->where('action', 'like', "%{$request->search}%")
                  ->orWhere('keterangan', 'like', "%{$request->search}%")
            )
            ->when($request->actor_type, fn($q) =>
                $q->where('actor_type', $request->actor_type)
            )
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.superadmin.activity-logs.index', compact('logs'));
    }
}