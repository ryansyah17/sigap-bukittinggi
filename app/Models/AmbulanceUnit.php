<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmbulanceUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_id',
        'nomor_kendaraan',
        'status',
        'lat',
        'lng',
        'lokasi_updated_at',
        'officer_id',
    ];

    protected $casts = [
        'lat'               => 'float',
        'lng'               => 'float',
        'lokasi_updated_at' => 'datetime',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function officer()
    {
        return $this->belongsTo(Officer::class);
    }

    public function updateLokasi(float $lat, float $lng): void
    {
        $this->update([
            'lat'               => $lat,
            'lng'               => $lng,
            'lokasi_updated_at' => now(),
        ]);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'tersedia';
    }
}