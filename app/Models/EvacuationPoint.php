<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvacuationPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'disaster_id',
        'nama',
        'alamat',
        'lat',
        'lng',
        'kapasitas',
        'jumlah_pengungsi',
        'pic_nama',
        'pic_hp',
        'status',
        'fasilitas',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function disaster()
    {
        return $this->belongsTo(Disaster::class);
    }

    public function aidRequests()
    {
        return $this->hasMany(AidRequest::class);
    }

    public function aidDistributions()
    {
        return $this->hasMany(AidDistribution::class);
    }

    public function sisaKapasitas(): int
    {
        return max(0, $this->kapasitas - $this->jumlah_pengungsi);
    }

    public function persentaseIsi(): float
    {
        if ($this->kapasitas === 0) return 0;
        return round(($this->jumlah_pengungsi / $this->kapasitas) * 100, 1);
    }

    public function isPenuh(): bool
    {
        return $this->jumlah_pengungsi >= $this->kapasitas;
    }
}