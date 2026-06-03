<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nik',
        'nama',
        'nomor_hp',
        'password',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'kota',
        'foto_profil',
        'fcm_token',
        'otp_code',
        'otp_expires_at',
        'is_verified',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected $casts = [
        'otp_expires_at'  => 'datetime',
        'last_login_at'   => 'datetime',
        'is_verified'     => 'boolean',
        'is_active'       => 'boolean',
    ];

    public function emergencyReports()
    {
        return $this->hasMany(EmergencyReport::class);
    }

    public function bloodDonor()
    {
        return $this->hasOne(BloodDonor::class);
    }

    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class);
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'recipient');
    }

    public function isOtpValid(string $otp): bool
    {
        return $this->otp_code === $otp
            && $this->otp_expires_at
            && now()->lessThanOrEqualTo($this->otp_expires_at);
    }
}