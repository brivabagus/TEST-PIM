<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyrtByr extends Model
{
    protected $table = 'syrt_byr';

    protected $fillable = [
            'kode_byr',
            'nama_bayar',
            'durasi',
            'aktif',

        ];
}
