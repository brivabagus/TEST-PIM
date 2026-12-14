<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratPesanan;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;

class SuratPesananController extends Controller
{
    public function suratList()
    {
        $suratPesanan = SuratPesanan::with('customer')->orderBy('tanggal','DESC')->paginate(10);;
        $judul = 'Surat Pesanan';
        return view('surat.index', compact('suratPesanan','judul'));
    }
}
