<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'pmi_officer_id',
        'golongan',
        'rhesus',
        'jumlah_kantong',
        'status',
    ];

    public function pmiOfficer()
    {
        return $this->belongsTo(Officer::class, 'pmi_officer_id');
    }

    public function hitungStatus(): string
    {
        if ($this->jumlah_kantong === 0) return 'kritis';
        if ($this->jumlah_kantong <= 5)  return 'menipis';
        return 'aman';
    }

    public function syncStatus(): void
    {
        $this->update(['status' => $this->hitungStatus()]);
    }

    public function labelLengkap(): string
    {
        return $this->golongan . $this->rhesus;
    }
}