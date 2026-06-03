<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthService
{
    const OTP_EXPIRES_MINUTES = 5;

    public function generateOtp(User $user): string
    {
        // Di production ganti dengan SMS gateway sungguhan
        // Saat ini generate OTP dan simpan ke DB
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp_code'        => $otp,
            'otp_expires_at'  => now()->addMinutes(self::OTP_EXPIRES_MINUTES),
        ]);

        // Log OTP ke console saat development
        Log::info("OTP untuk {$user->nomor_hp}: {$otp}");

        // TODO: Kirim via SMS gateway (Twilio, Zenziva, dll)
        // $this->sendSms($user->nomor_hp, "Kode OTP SIGAP Anda: {$otp}");

        return $otp;
    }

    public function verifyOtp(User $user, string $otp): bool
    {
        if (!$user->isOtpValid($otp)) {
            return false;
        }

        $user->update([
            'is_verified'    => true,
            'otp_code'       => null,
            'otp_expires_at' => null,
        ]);

        return true;
    }

    public function createTokenForUser(User $user, ?string $fcmToken = null): string
    {
        // Hapus token lama
        $user->tokens()->delete();

        if ($fcmToken) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        $user->update(['last_login_at' => now()]);

        return $user->createToken('user-mobile-token')->plainTextToken;
    }

    public function createTokenForOfficer($officer, ?string $fcmToken = null): string
    {
        $officer->tokens()->delete();

        if ($fcmToken) {
            $officer->update(['fcm_token' => $fcmToken]);
        }

        $officer->update(['last_login_at' => now()]);

        return $officer->createToken('officer-dashboard-token')->plainTextToken;
    }

    public function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\s+/', '', $phone);

        if (str_starts_with($phone, '+62')) {
            return '0' . substr($phone, 3);
        }

        if (str_starts_with($phone, '62')) {
            return '0' . substr($phone, 2);
        }

        return $phone;
    }
}