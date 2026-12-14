<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterProduk;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;

class MasterProdukController extends Controller
{
    public function produkList()
    {
        $mp = MasterProduk::where('status',1)->get();
        $judul = 'Produk';
        return view('master.produk.index', compact('mp','judul'));
    }

    public function produkSaveRecord(Request $request)
    {
         $request->validate([
            'kode'              => 'required|string',
            'deskripsi'         => 'required|string',
            'satuan'            => 'required|string',
            'satuan_kubikasi'   => 'required|string',
            'weight_kg_karton'  => 'required|numeric|min:0',
            'volume_m3_karton'  => 'required|numeric|min:0',
            'konversi'          => 'required|numeric|min:0',
            'harga_satuan'      => 'required|numeric|min:0',
        ]);


        try {
            $syrt = MasterProduk::updateOrCreate(
                ['id' => $request->id],
                [
                    'kode'                  => Str::upper($request->kode),
                    'deskripsi'             => Str::upper($request->deskripsi),
                    'satuan'                => Str::upper($request->satuan),
                    'satuan_kubikasi'       => Str::upper($request->satuan_kubikasi),
                    'weight_kg_karton'      => $request->weight_kg_karton,
                    'volume_m3_karton'      => $request->volume_m3_karton,
                    'konversi'              => $request->konversi,
                    'harga_satuan'          => $request->harga_satuan,
                    'status'                => 1,

                ]
            );


            if ($syrt->wasRecentlyCreated) {
                toastr::success('Data Produk berhasil ditambahkan!', 'Success');
            } else {
                toastr::success('Data Produk berhasil diperbarui!', 'Success');
            }
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error($e);
            Toastr::error('Produk  Gagal dibuat', 'Error');
            return redirect()->back();
        }
    }

    public function produkDeleteRecord(Request $request)
    {
        try {
            // dd($request->id_delete);
            $syarat = MasterProduk::findOrFail($request->id_delete);
            $syarat->status = 0;
            $syarat->update();


            Toastr::success('Produk Berhasil dihapus', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error($e); // Log the error
            Toastr::error('Produk Gagal dihapus', 'Error');
            return redirect()->back();
        }
    }
}
