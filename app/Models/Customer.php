<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';

    protected $fillable = [
            'kode',
            'gelar',
            'nama_customer',
            'identitas',
            'identitasNumber',
            'nama_perusahaan',
            'alamat',
            'shipping_address',
            'telepon',
            'email',
            'npwp',

        ];
}
