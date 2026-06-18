<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withTrashed()
            ->when($request->search, fn($q) =>
                $q->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('nomor_hp', 'like', "%{$request->search}%")
                  ->orWhere('nik', 'like', "%{$request->search}%")
            )
            ->when($request->kota, fn($q) =>
                $q->where('kota', $request->kota)
            )
            ->when($request->status === 'aktif', fn($q) =>
                $q->where('is_active', true)->whereNull('deleted_at')
            )
            ->when($request->status === 'nonaktif', fn($q) =>
                $q->where('is_active', false)
            )
            ->when($request->status === 'hapus', fn($q) =>
                $q->onlyTrashed()
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'      => User::count(),
            'aktif'      => User::where('is_active', true)->count(),
            'terverifikasi' => User::where('is_verified', true)->count(),
        ];

        return view('admin.superadmin.users.index', compact('users', 'stats'));
    }

    public function show(int $id)
    {
        $user = User::withTrashed()
            ->with(['emergencyReports', 'bloodDonor', 'bloodRequests'])
            ->findOrFail($id);

        return view('admin.superadmin.users.show', compact('user'));
    }

    public function toggleActive(int $id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "User {$user->nama} berhasil {$status}.");
    }

    public function restore(int $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        $user->update(['is_active' => true]);

        return back()->with('success', "User {$user->nama} berhasil dipulihkan.");
    }

    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        $nama = $user->nama;

        $user->tokens()->delete();
        $user->delete(); // Soft delete

        return back()->with('success', "User {$nama} berhasil dihapus.");
    }
}