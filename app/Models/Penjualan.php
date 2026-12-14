<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use DB;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
            'kode',
            'no_penjualan',
            'customer_id',
            'tanggal',
            'tanggal_tempo',
            'id_pembayaran',
            'keterangan',
            'total_harga',
            'persen',
            'nilai_ppn',
            'dp',
            'sisa_tagihan',
            'status',

        ];

    public static function generateNoPenjualan($tanggal)
    {
        $tanggal = Carbon::parse($tanggal);

        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III',
            4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX',
            10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        $bulan = $bulanRomawi[$tanggal->month];
        $tahun = $tanggal->year;

        $data = DB::table('penjualan')
            ->where('no_penjualan', 'like', "%/PNJ/{$bulan}/{$tahun}")
            ->pluck('no_penjualan');

        $nomorTerakhir = 0;

        foreach ($data as $noPenjualan) {
            if (preg_match('/^(\d+)\/PNJ\//', $noPenjualan, $matches)) {
                $nomorTerakhir = max($nomorTerakhir, (int) $matches[1]);
            }
        }

        return ($nomorTerakhir + 1) . '/PNJ/' . $bulan . '/' . $tahun;
    }
}


