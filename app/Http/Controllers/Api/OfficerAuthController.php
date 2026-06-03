<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\OfficerResource;
use App\Models\Officer;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OfficerAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Login officer via email & password
     * Digunakan oleh dashboard admin (web) dan app petugas lapangan
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'     => ['required', 'email'],
            'password'  => ['required', 'string'],
            'fcm_token' => ['nullable', 'string'],
        ]);

        $officer = Officer::where('email', $request->email)->first();

        if (!$officer || !Hash::check($request->password, $officer->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if (!$officer->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Hubungi super admin.',
            ], 403);
        }

        $token = $this->authService->createTokenForOfficer(
            $officer,
            $request->fcm_token
        );

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'token'   => $token,
                'officer' => new OfficerResource($officer),
            ],
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        try {
            $officer = $request->user('officer');

            return response()->json([
                'success' => true,
                'data'    => new OfficerResource($officer),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Update lokasi officer (untuk tracking di peta)
     */
    public function updateLokasi(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $officer = $request->user('officer');
        $officer->update([
            'lat' => $request->lat,
            'lng' => $request->lng,
        ]);

        // Update lokasi unit yang ditugaskan
        if ($officer->unit_id && $officer->unit) {
            $officer->unit->update([
                'lat'               => $request->lat,
                'lng'               => $request->lng,
                'lokasi_updated_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lokasi berhasil diperbarui.',
        ]);
    }

    /**
     * Update FCM token officer
     */
    public function updateFcmToken(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => ['required', 'string'],
        ]);

        $request->user('officer')->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FCM token berhasil diperbarui.',
        ]);
    }

    /**
     * Logout officer
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user('officer')->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}