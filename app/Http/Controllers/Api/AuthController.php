<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\VerifyOtpRequest;
use App\Http\Resources\Api\UserResource;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Register akun baru masyarakat
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $data             = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['kota']     = $data['kota'] ?? 'bukittinggi';

        $user = User::create($data);

        // Generate dan kirim OTP
        $otp = $this->authService->generateOtp($user);

        // Saat development tampilkan OTP di response
        // Di production hapus field 'otp' dari response
        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil. Kode OTP telah dikirim ke nomor HP Anda.',
            'data'    => [
                'nomor_hp' => $user->nomor_hp,
                'otp_dev'  => config('app.debug') ? $otp : null,
            ],
        ], 201);
    }

    /**
     * Request OTP (login step 1)
     */
    public function requestOtp(Request $request): JsonResponse
    {
        $request->validate([
            'nomor_hp' => [
                'required',
                'regex:/^(\+62|62|0)[0-9]{8,13}$/',
            ],
        ]);

        $phone = $this->authService->normalizePhone($request->nomor_hp);

        $user = User::where('nomor_hp', $phone)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP tidak terdaftar.',
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Hubungi admin.',
            ], 403);
        }

        $otp = $this->authService->generateOtp($user);

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP telah dikirim.',
            'data'    => [
                'nomor_hp'   => $user->nomor_hp,
                'expires_in' => AuthService::OTP_EXPIRES_MINUTES . ' menit',
                'otp_dev'    => config('app.debug') ? $otp : null,
            ],
        ]);
    }

    /**
     * Verifikasi OTP (login step 2)
     */
    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        $phone = $this->authService->normalizePhone($request->nomor_hp);

        $user = User::where('nomor_hp', $phone)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP tidak ditemukan.',
            ], 404);
        }

        if (!$this->authService->verifyOtp($user, $request->otp_code)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        $token = $this->authService->createTokenForUser(
            $user,
            $request->fcm_token
        );

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'token' => $token,
                'user'  => new UserResource($user),
            ],
        ]);
    }

    /**
     * Login dengan password (alternatif tanpa OTP)
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $phone = $this->authService->normalizePhone($request->nomor_hp);

        $user = User::where('nomor_hp', $phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP atau password salah.',
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Hubungi admin.',
            ], 403);
        }

        $token = $this->authService->createTokenForUser(
            $user,
            $request->fcm_token
        );

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'token' => $token,
                'user'  => new UserResource($user),
            ],
        ]);
    }

    /**
     * Ambil data profil user yang sedang login
     */
    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => new UserResource($request->user()),
        ]);
    }

    /**
     * Update FCM token
     */
    public function updateFcmToken(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => ['required', 'string'],
        ]);

        $request->user()->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FCM token berhasil diperbarui.',
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}