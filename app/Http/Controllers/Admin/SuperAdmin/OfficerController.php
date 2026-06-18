<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SuperAdmin\StoreOfficerRequest;
use App\Http\Requests\Admin\SuperAdmin\UpdateOfficerRequest;
use App\Models\Hospital;
use App\Models\FireStation;
use App\Models\Officer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OfficerController extends Controller
{
    public function index(Request $request)
    {
        $officers = Officer::with('roles')
            ->when($request->instansi, fn($q) =>
                $q->where('instansi', $request->instansi)
            )
            ->when($request->search, fn($q) =>
                $q->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.superadmin.officers.index', compact('officers'));
    }

    public function create()
    {
        $hospitals     = Hospital::where('is_active', true)->get();
        $fireStations  = FireStation::where('is_active', true)->get();

        return view('admin.superadmin.officers.create',
            compact('hospitals', 'fireStations')
        );
    }

    public function store(StoreOfficerRequest $request)
    {
        $data             = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $officer = Officer::create($data);
        $officer->assignRole($request->instansi);

        return redirect()
            ->route('admin.superadmin.officers.index')
            ->with('success', "Officer {$officer->nama} berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $officer      = Officer::with('roles')->findOrFail($id);
        $hospitals    = Hospital::where('is_active', true)->get();
        $fireStations = FireStation::where('is_active', true)->get();

        return view('admin.superadmin.officers.edit',
            compact('officer', 'hospitals', 'fireStations')
        );
    }

    public function update(UpdateOfficerRequest $request, int $id)
    {
        $officer = Officer::findOrFail($id);
        $data    = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $officer->update($data);

        // Sync role jika instansi berubah
        if ($request->filled('instansi')) {
            $officer->syncRoles([$request->instansi]);
        }

        return redirect()
            ->route('admin.superadmin.officers.index')
            ->with('success', "Data officer {$officer->nama} berhasil diperbarui.");
    }

    public function toggleActive(int $id)
    {
        $officer = Officer::findOrFail($id);
        $officer->update(['is_active' => !$officer->is_active]);

        $status = $officer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Officer {$officer->nama} berhasil {$status}.");
    }

    public function destroy(int $id)
    {
        $officer = Officer::findOrFail($id);
        $nama    = $officer->nama;

        $officer->tokens()->delete();
        $officer->delete();

        return redirect()
            ->route('admin.superadmin.officers.index')
            ->with('success', "Officer {$nama} berhasil dihapus.");
    }
}