<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tipe',
        'deskripsi',
        'lat',
        'lng',
        'radius_dampak',
        'wilayah',
        'kota',
        'status',
        'jumlah_korban',
        'jumlah_pengungsi',
        'declared_by',
        'declared_at',
        'selesai_at',
    ];

    protected $casts = [
        'lat'          => 'float',
        'lng'          => 'float',
        'declared_at'  => 'datetime',
        'selesai_at'   => 'datetime',
    ];

    public function declaredBy()
    {
        return $this->belongsTo(Officer::class, 'declared_by');
    }

    public function evacuationPoints()
    {
        return $this->hasMany(EvacuationPoint::class);
    }

    public function aidItems()
    {
        return $this->hasMany(AidItem::class);
    }

    public function aidRequests()
    {
        return $this->hasMany(AidRequest::class);
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function totalKapasitasPengungsian(): int
    {
        return $this->evacuationPoints()->sum('kapasitas');
    }

    public function totalPengungsi(): int
    {
        return $this->evacuationPoints()->sum('jumlah_pengungsi');
    }
}