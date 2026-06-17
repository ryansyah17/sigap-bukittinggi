<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $officer = Auth::guard('officer')->user();

        // Redirect ke dashboard sesuai instansi
        return match($officer->instansi) {
            'superadmin' => redirect()->route('admin.superadmin.dashboard'),
            'pmi'        => redirect()->route('admin.pmi.dashboard'),
            'rs',
            'puskesmas'  => redirect()->route('admin.rs.dashboard'),
            'damkar'     => redirect()->route('admin.damkar.dashboard'),
            'bpbd'       => redirect()->route('admin.bpbd.dashboard'),
            default      => abort(403, 'Instansi tidak dikenali.'),
        };
    }
}