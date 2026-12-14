<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';

    protected $fillable = [
            'penjualan_id',
            'kode_produk',
            'nama_produk',
            'qty',
            'satuan',
            'harga_satuan',
            'harga',

        ];
}
