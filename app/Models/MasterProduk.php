<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterProduk extends Model
{
    protected $table = 'master_produk';

    protected $fillable = [
            'kode',
            'deskripsi',
            'satuan',
            'satuan_kubikasi',
            'weight_kg_karton',
            'volume_m3_karton',
            'konversi',
            'harga_satuan',
            'status'
    ];

    protected $casts = [
        'weight_kg_karton' => 'decimal:2',
        'volume_m3_karton' => 'decimal:3',
        'konversi' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
    ];
}
