<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tipe',
        'alamat',
        'lat',
        'lng',
        'telepon',
        'kapasitas_igd',
        'igd_tersedia',
        'kota',
        'is_active',
    ];

    protected $casts = [
        'lat'        => 'float',
        'lng'        => 'float',
        'is_active'  => 'boolean',
    ];

    public function ambulanceUnits()
    {
        return $this->hasMany(AmbulanceUnit::class);
    }

    public function officers()
    {
        return $this->morphMany(Officer::class, 'unit');
    }

    public function availableAmbulances()
    {
        return $this->hasMany(AmbulanceUnit::class)
                    ->where('status', 'tersedia');
    }
}