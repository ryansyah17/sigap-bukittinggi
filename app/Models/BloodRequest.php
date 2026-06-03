<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_pasien',
        'golongan',
        'rhesus',
        'jumlah_kantong',
        'rs_tujuan',
        'alasan',
        'urgency',
        'status',
        'handled_by',
        'fulfilled_at',
        'catatan_pmi',
    ];

    protected $casts = [
        'fulfilled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handledBy()
    {
        return $this->belongsTo(Officer::class, 'handled_by');
    }

    public function labelDarah(): string
    {
        return $this->golongan . $this->rhesus;
    }

    public function isKritis(): bool
    {
        return $this->urgency === 'kritis';
    }
}