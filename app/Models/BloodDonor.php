<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BloodDonor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'golongan',
        'rhesus',
        'tanggal_lahir',
        'berat_badan',
        'terakhir_donor',
        'is_available',
        'catatan_kesehatan',
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date',
        'terakhir_donor' => 'date',
        'is_available'   => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bisaDonorLagi(): bool
    {
        if (!$this->terakhir_donor) return true;
        return $this->terakhir_donor->addMonths(3)->isPast();
    }

    public function labelDarah(): string
    {
        return $this->golongan . $this->rhesus;
    }
}