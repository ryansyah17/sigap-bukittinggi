<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AidDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'aid_item_id',
        'aid_request_id',
        'evacuation_point_id',
        'jumlah_dikirim',
        'jumlah_diterima',
        'officer_id',
        'status',
        'officer_lat',
        'officer_lng',
        'dikirim_at',
        'diterima_at',
        'foto_bukti',
        'catatan',
    ];

    protected $casts = [
        'foto_bukti'  => 'array',
        'officer_lat' => 'float',
        'officer_lng' => 'float',
        'dikirim_at'  => 'datetime',
        'diterima_at' => 'datetime',
    ];

    public function aidItem()
    {
        return $this->belongsTo(AidItem::class);
    }

    public function aidRequest()
    {
        return $this->belongsTo(AidRequest::class);
    }

    public function evacuationPoint()
    {
        return $this->belongsTo(EvacuationPoint::class);
    }

    public function officer()
    {
        return $this->belongsTo(Officer::class);
    }

    public function isDiterima(): bool
    {
        return in_array($this->status, ['diterima', 'sebagian_diterima']);
    }
}