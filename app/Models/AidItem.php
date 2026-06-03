<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AidItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'disaster_id',
        'kategori',
        'nama_item',
        'satuan',
        'jumlah_tersedia',
        'jumlah_terdistribusi',
        'sumber',
        'donatur_nama',
        'donatur_kontak',
        'registered_by',
    ];

    public function disaster()
    {
        return $this->belongsTo(Disaster::class);
    }

    public function distributions()
    {
        return $this->hasMany(AidDistribution::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(Officer::class, 'registered_by');
    }

    public function sisaStok(): int
    {
        return max(0, $this->jumlah_tersedia - $this->jumlah_terdistribusi);
    }

    public function isHabis(): bool
    {
        return $this->sisaStok() === 0;
    }
}