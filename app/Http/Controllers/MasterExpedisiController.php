<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterEkspedisi;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;


class MasterExpedisiController extends Controller
{
    public function expedisiList()
    {
        $cd = MasterEkspedisi::where('status',1)->get();
        $judul = 'Master Expedisi';
        return view('master.expedisi.index', compact('cd','judul'));
    }

    public function expedisiSaveRecord(Request $request)
    {
         $request->validate([
            'nama_expedisi' => 'required',
        ]);


        try {
            $syrt = MasterEkspedisi::updateOrCreate(
                ['id' => $request->id],
                [
                    'nama_ekspedisi'       => Str::upper($request->nama_expedisi),
                    'tarif_kg'              => $request->tarif_kg ?: NULL,
                    'tarif_m3'              => $request->tarif_m3 ?: NULL,
                    'status'                => 1,

                ]
            );


            if ($syrt->wasRecentlyCreated) {
                toastr::success('Data ekspedisi berhasil ditambahkan!', 'Success');
            } else {
                toastr::success('Data ekspedisi berhasil diperbarui!', 'Success');
            }
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error($e);
            Toastr::error('Master Expedisi  Gagal dibuat', 'Error');
            return redirect()->back();
        }
    }

    public function expedisiDeleteRecord(Request $request)
    {
        try {
            // dd($request->id_delete);
            $syarat = MasterEkspedisi::findOrFail($request->id_delete);
            $syarat->status = 0;
            $syarat->update();


            Toastr::success('Master Expedisi Berhasil di hapus', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error($e); // Log the error
            Toastr::error('Master Expedisi Dihapus', 'Error');
            return redirect()->back();
        }
    }


}
