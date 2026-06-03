<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FireStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'lat',
        'lng',
        'telepon',
        'wilayah_tanggung_jawab',
        'kota',
        'is_active',
    ];

    protected $casts = [
        'lat'       => 'float',
        'lng'       => 'float',
        'is_active' => 'boolean',
    ];

    public function fireUnits()
    {
        return $this->hasMany(FireUnit::class);
    }

    public function officers()
    {
        return $this->morphMany(Officer::class, 'unit');
    }

    public function availableUnits()
    {
        return $this->hasMany(FireUnit::class)
                    ->where('status', 'tersedia');
    }
}