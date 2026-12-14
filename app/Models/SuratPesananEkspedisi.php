<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPesananEkspedisi extends Model
{
    protected $table = 'surat_pesanan_ekspedisi';

    protected $fillable = [
            'surat_pesanan_id',
            'master_ekspedisi_id',
            'nama_ekspedisi',
            'tarif_kg',
            'tarif_m3',
            'biaya_berdasarkan_kg',
            'biaya_berdasarkan_m3',
            'biaya_dipakai',
            'dasar_perhitungan',
    ];

    protected $casts = [
        'tarif_kg' => 'decimal:2',
        'tarif_m3' => 'decimal:2',
        'biaya_berdasarkan_kg' => 'decimal:2',
        'biaya_berdasarkan_m3' => 'decimal:2',
        'biaya_dipakai' => 'decimal:2',
    ];

    public function suratPesanan(): BelongsTo
    {
        return $this->belongsTo(SuratPesanan::class, 'surat_pesanan_id');
    }

    public function ekspedisi(): BelongsTo
    {
        return $this->belongsTo(MasterEkspedisi::class, 'master_ekspedisi_id');
    }
}
