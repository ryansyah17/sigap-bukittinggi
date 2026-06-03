<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmergencyReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'tipe',
        'deskripsi',
        'foto',
        'lat',
        'lng',
        'alamat_detail',
        'kota',
        'status',
        'assigned_unit_type',
        'assigned_unit_id',
        'handled_by',
        'response_at',
        'selesai_at',
        'rating',
        'catatan_petugas',
    ];

    protected $casts = [
        'foto'        => 'array',
        'lat'         => 'float',
        'lng'         => 'float',
        'response_at' => 'datetime',
        'selesai_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedUnit()
    {
        return $this->morphTo('assignedUnit', 'assigned_unit_type', 'assigned_unit_id');
    }

    public function handledBy()
    {
        return $this->belongsTo(Officer::class, 'handled_by');
    }

    public function isMasuk(): bool
    {
        return $this->status === 'masuk';
    }

    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    public function responTime(): ?string
    {
        if (!$this->response_at) return null;
        return $this->created_at->diffForHumans($this->response_at, true);
    }
}