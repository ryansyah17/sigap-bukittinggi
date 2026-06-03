<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_type',
        'actor_id',
        'action',
        'ref_id',
        'ref_type',
        'keterangan',
        'ip_address',
    ];

    public function actor()
    {
        return $this->morphTo();
    }

    public static function catat(
        string $actorType,
        int $actorId,
        string $action,
        ?int $refId = null,
        ?string $refType = null,
        ?string $keterangan = null
    ): void {
        static::create([
            'actor_type'  => $actorType,
            'actor_id'    => $actorId,
            'action'      => $action,
            'ref_id'      => $refId,
            'ref_type'    => $refType,
            'keterangan'  => $keterangan,
            'ip_address'  => request()->ip(),
        ]);
    }
}