<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReportRequest;
use App\Http\Resources\Api\EmergencyReportResource;
use App\Models\EmergencyReport;
use App\Services\EmergencyReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmergencyReportController extends Controller
{
    public function __construct(
        protected EmergencyReportService $service
    ) {}

    /**
     * Daftar laporan milik user yang login
     */
    public function index(Request $request): JsonResponse
    {
        $reports = EmergencyReport::with(['user', 'assignedUnit', 'handledBy'])
            ->where('user_id', $request->user()->id)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);

        return $this->paginated(
            $reports->through(fn($r) => new EmergencyReportResource($r)),
            'Daftar laporan berhasil diambil.'
        );
    }

    /**
     * Buat laporan baru
     */
    public function store(StoreReportRequest $request): JsonResponse
    {
        $user   = $request->user();
        $report = $this->service->buatLaporan($user, $request->validated() + [
            'foto' => $request->file('foto', []),
        ]);

        return $this->success(
            new EmergencyReportResource($report->load(['user'])),
            'Laporan darurat berhasil dikirim.',
            201
        );
    }

    /**
     * Detail satu laporan
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $report = EmergencyReport::with(['user', 'assignedUnit', 'handledBy'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return $this->success(
            new EmergencyReportResource($report),
            'Detail laporan berhasil diambil.'
        );
    }

    /**
     * Beri rating setelah laporan selesai
     */
    public function rating(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $report = EmergencyReport::where('user_id', $request->user()->id)
            ->findOrFail($id);

        try {
            $this->service->beriRating($report, $request->rating);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 422);
        }

        return $this->success(null, 'Rating berhasil diberikan.');
    }

    /**
     * Laporan aktif di area user (untuk peta)
     */
    public function aktifArea(Request $request): JsonResponse
    {
        if ($request->has('kota')) {
            $request->merge([
                'kota' => strtolower(trim($request->kota)),
            ]);
        }

        $request->validate([
            'kota' => ['nullable', 'in:bukittinggi,agam,padang_panjang'],
        ]);

        $reports = EmergencyReport::with('user:id,nama')
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->when(
                $request->kota,
                fn($q) => $q->where('kota', $request->kota)
            )
            ->latest()
            ->limit(50)
            ->get();

        return $this->success(
            EmergencyReportResource::collection($reports),
            'Laporan aktif di area berhasil diambil.'
        );
    }
}