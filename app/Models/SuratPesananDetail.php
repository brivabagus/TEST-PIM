<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPesananDetail extends Model
{
    protected $table = 'surat_pesanan_detail';

    protected $fillable = [
            'surat_pesanan_id',
            'master_produk_id',
            'kode_produk',
            'deskripsi_produk',
            'satuan',
            'qty',
            'harga_satuan',
            'dpp',
            'jumlah_karton',
            'berat_kg',
            'volume_m3',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'dpp' => 'decimal:2',
        'jumlah_karton' => 'decimal:2',
        'berat_kg' => 'decimal:2',
        'volume_m3' => 'decimal:2',
    ];

    public function suratPesanan(): BelongsTo
    {
        return $this->belongsTo(SuratPesanan::class, 'surat_pesanan_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(MasterProduk::class, 'master_produk_id');
    }
}
