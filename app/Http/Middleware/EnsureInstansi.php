<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureInstansi
{
    public function handle(Request $request, Closure $next, string ...$instansi)
    {
        $officer = Auth::guard('officer')->user();

        if (!$officer) {
            return redirect()->route('admin.login');
        }

        // Superadmin bisa akses semua
        if ($officer->instansi === 'superadmin') {
            return $next($request);
        }

        if (!in_array($officer->instansi, $instansi)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}