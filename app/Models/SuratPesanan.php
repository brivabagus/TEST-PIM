<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratPesanan extends Model
{
    protected $table = 'surat_pesanan';

    protected $fillable = [
            'nomor_sp',
            'tanggal',
            'customer_id',
            'total_dpp',
            'total_berat_kg',
            'total_volume_m3',
            'total_biaya_ekspedisi',
            'cost_ratio',
            'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_dpp' => 'decimal:2',
        'total_berat_kg' => 'decimal:2',
        'total_volume_m3' => 'decimal:2',
        'total_biaya_ekspedisi' => 'decimal:2',
        'cost_ratio' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(SuratPesananDetail::class, 'surat_pesanan_id');
    }

    public function ekspedisis(): HasMany
    {
        return $this->hasMany(SuratPesananEkspedisi::class, 'surat_pesanan_id');
    }
}
