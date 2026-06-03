<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Officer extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $guard_name = 'officer';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'instansi',
        'jabatan',
        'nomor_hp',
        'unit_id',
        'unit_type',
        'foto',
        'fcm_token',
        'lat',
        'lng',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'lat'           => 'float',
        'lng'           => 'float',
        'is_active'     => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function unit()
    {
        return $this->morphTo('unit', 'unit_type', 'unit_id');
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'recipient');
    }

    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'actor');
    }

    public function isPmi(): bool
    {
        return $this->instansi === 'pmi';
    }

    public function isDamkar(): bool
    {
        return $this->instansi === 'damkar';
    }

    public function isBpbd(): bool
    {
        return $this->instansi === 'bpbd';
    }

    public function isRs(): bool
    {
        return in_array($this->instansi, ['rs', 'puskesmas']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->instansi === 'superadmin';
    }
}