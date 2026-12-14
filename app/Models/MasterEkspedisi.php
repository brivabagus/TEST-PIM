<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterEkspedisi extends Model
{
    protected $table = 'master_ekspedisi';

    protected $fillable = [
        'nama_ekspedisi',
        'tarif_kg',
        'tarif_m3',
        'status'
    ];

    protected $casts = [
        'tarif_kg' => 'decimal:2',
        'tarif_m3' => 'decimal:2',
    ];
}
