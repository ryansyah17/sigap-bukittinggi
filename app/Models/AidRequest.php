<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AidRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'evacuation_point_id',
        'disaster_id',
        'kategori',
        'nama_item',
        'jumlah_dibutuhkan',
        'satuan',
        'urgency',
        'status',
        'requested_by',
        'catatan',
    ];

    public function evacuationPoint()
    {
        return $this->belongsTo(EvacuationPoint::class);
    }

    public function disaster()
    {
        return $this->belongsTo(Disaster::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(Officer::class, 'requested_by');
    }

    public function distributions()
    {
        return $this->hasMany(AidDistribution::class);
    }

    public function jumlahSudahDiterima(): int
    {
        return $this->distributions()
                    ->whereIn('status', ['diterima', 'sebagian_diterima'])
                    ->sum('jumlah_diterima');
    }

    public function isKritis(): bool
    {
        return $this->urgency === 'kritis';
    }
}