<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DispatchUnitRequest;
use App\Http\Requests\Admin\UpdateReportStatusRequest;
use App\Models\AmbulanceUnit;
use App\Models\EmergencyReport;
use App\Models\FireUnit;
use App\Services\EmergencyReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyReportController extends Controller
{
    public function __construct(
        protected EmergencyReportService $service
    ) {}

    public function index(Request $request)
    {
        $officer = Auth::guard('officer')->user();

        $query = EmergencyReport::with(['user', 'handledBy', 'assignedUnit'])
            ->latest();

        // Filter berdasarkan instansi
        if ($officer->instansi === 'damkar') {
            $query->whereIn('tipe', ['kebakaran', 'lainnya']);
        } elseif (in_array($officer->instansi, ['rs', 'puskesmas'])) {
            $query->whereIn('tipe', ['medis', 'kecelakaan', 'lainnya']);
        } elseif ($officer->instansi === 'bpbd') {
            $query->whereIn('tipe', ['banjir', 'longsor', 'gempa', 'lainnya']);
        }

        // Filter tambahan dari request
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('deskripsi', 'like', "%{$request->search}%")
                  ->orWhere('alamat_detail', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($u) =>
                      $u->where('nama', 'like', "%{$request->search}%")
                  );
            });
        }

        $reports = $query->paginate(15)->withQueryString();

        $stats = [
            'total'       => EmergencyReport::count(),
            'masuk'       => EmergencyReport::where('status', 'masuk')->count(),
            'diproses'    => EmergencyReport::where('status', 'diproses')->count(),
            'selesai'     => EmergencyReport::where('status', 'selesai')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'stats'));
    }

    public function show(int $id)
    {
        $report = EmergencyReport::with([
            'user',
            'handledBy',
            'assignedUnit',
        ])->findOrFail($id);

        // Ambil unit tersedia sesuai tipe laporan
        $availableUnits = $this->getAvailableUnits($report->tipe);

        return view('admin.reports.show', compact('report', 'availableUnits'));
    }

    public function updateStatus(UpdateReportStatusRequest $request, int $id)
    {
        $report  = EmergencyReport::findOrFail($id);
        $officer = Auth::guard('officer')->user();

        $extra = [];
        if ($request->filled('catatan_petugas')) {
            $extra['catatan_petugas'] = $request->catatan_petugas;
        }

        $this->service->updateStatus(
            $report,
            $request->status,
            $officer,
            $extra
        );

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function dispatch(DispatchUnitRequest $request, int $id)
    {
        $report  = EmergencyReport::findOrFail($id);
        $officer = Auth::guard('officer')->user();

        // Update status unit menjadi bertugas
        $unitType = $request->unit_type;
        $unitId   = $request->unit_id;

        if ($unitType === 'App\\Models\\AmbulanceUnit') {
            AmbulanceUnit::where('id', $unitId)
                ->update(['status' => 'bertugas']);
        } elseif ($unitType === 'App\\Models\\FireUnit') {
            FireUnit::where('id', $unitId)
                ->update(['status' => 'bertugas']);
        }

        // Assign unit ke laporan
        $this->service->assignUnit($report, $unitType, $unitId);

        // Update status laporan jadi diproses
        $this->service->updateStatus($report, 'diproses', $officer);

        return back()->with('success', 'Unit berhasil di-dispatch ke lokasi.');
    }

    public function selesai(int $id)
    {
        $report  = EmergencyReport::with('assignedUnit')->findOrFail($id);
        $officer = Auth::guard('officer')->user();

        // Kembalikan status unit menjadi tersedia
        if ($report->assigned_unit_id) {
            if ($report->assigned_unit_type === 'App\\Models\\AmbulanceUnit') {
                AmbulanceUnit::where('id', $report->assigned_unit_id)
                    ->update(['status' => 'tersedia']);
            } elseif ($report->assigned_unit_type === 'App\\Models\\FireUnit') {
                FireUnit::where('id', $report->assigned_unit_id)
                    ->update(['status' => 'tersedia']);
            }
        }

        $this->service->updateStatus($report, 'selesai', $officer);

        return back()->with('success', 'Laporan ditandai selesai.');
    }

    public function tolak(Request $request, int $id)
    {
        $request->validate([
            'catatan_petugas' => ['required', 'string', 'min:5'],
        ]);

        $report  = EmergencyReport::findOrFail($id);
        $officer = Auth::guard('officer')->user();

        $this->service->updateStatus($report, 'ditolak', $officer, [
            'catatan_petugas' => $request->catatan_petugas,
        ]);

        return back()->with('success', 'Laporan berhasil ditolak.');
    }

    private function getAvailableUnits(string $tipe): array
    {
        $units = [];

        if (in_array($tipe, ['medis', 'kecelakaan', 'lainnya'])) {
            $units['ambulans'] = AmbulanceUnit::with('hospital:id,nama')
                ->where('status', 'tersedia')
                ->get()
                ->map(fn($u) => [
                    'id'       => $u->id,
                    'label'    => $u->nomor_kendaraan . ' — ' . ($u->hospital?->nama ?? '-'),
                    'type'     => 'App\\Models\\AmbulanceUnit',
                    'lat'      => $u->lat,
                    'lng'      => $u->lng,
                ]);
        }

        if (in_array($tipe, ['kebakaran', 'lainnya'])) {
            $units['damkar'] = FireUnit::with('fireStation:id,nama')
                ->where('status', 'tersedia')
                ->get()
                ->map(fn($u) => [
                    'id'       => $u->id,
                    'label'    => $u->nomor_kendaraan . ' (' . $u->tipe . ') — ' . ($u->fireStation?->nama ?? '-'),
                    'type'     => 'App\\Models\\FireUnit',
                    'lat'      => $u->lat,
                    'lng'      => $u->lng,
                ]);
        }

        return $units;
    }
}