<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Servis extends Model
{
    protected $fillable = [
        'kendaraan_id',
        'tanggal_servis',
        'jenis_servis',
        'keluhan',
        'biaya',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_servis' => 'date',
            'biaya' => 'decimal:2',
        ];
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }
}