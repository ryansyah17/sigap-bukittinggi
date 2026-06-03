<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BroadcastAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'pesan',
        'tipe',
        'area',
        'sent_by',
        'total_penerima',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function sentBy()
    {
        return $this->belongsTo(Officer::class, 'sent_by');
    }
}