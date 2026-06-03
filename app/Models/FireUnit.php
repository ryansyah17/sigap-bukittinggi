<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FireUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'fire_station_id',
        'nomor_kendaraan',
        'tipe',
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

    public function fireStation()
    {
        return $this->belongsTo(FireStation::class);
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