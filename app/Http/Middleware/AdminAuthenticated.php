<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('officer')->check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $officer = Auth::guard('officer')->user();

        if (!$officer->is_active) {
            Auth::guard('officer')->logout();
            return redirect()->route('admin.login')
                ->with('error', 'Akun Anda tidak aktif.');
        }

        // Bagikan data officer ke semua view
        view()->share('authOfficer', $officer);

        return $next($request);
    }
}