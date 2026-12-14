<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;

class CustomerController extends Controller
{
    public function customerList()
    {
        $cs = Customer::where('status',1)->get();
        $judul = 'Customer LIst';
        return view('customer.index', compact('cs','judul'));
    }


    public function createCustomer()
    {
        return view('customer.create');
    }

    public function customerSaveRecord(Request $request)
    {
        $request->validate([
            'gelar'             => 'required|string',
            'full_name'         => 'required|string',
            'identitas'         => 'required|string',
            'identitasNumber'   => 'required|string',
            'email'             => 'required|string',
            'nama_perusahaan'   => 'required|string',
            'telepon'           => 'required|string',
            'npwp'              => 'required|string',
            'billing_address'   => 'required|string',

        ]);


        try {
            $shipping_address = empty($request->shipping_address) ? $request->billing_address : $request->shipping_address;

            $han = new Customer();
                $han->fill([
                    'kode'                  => Str::upper(Str::random(6)),
                    'gelar'                 => $request->gelar,
                    'nama_customer'         => ucwords($request->full_name),
                    'identitas'             => Str::upper($request->identitas),
                    'identitasNumber'       => $request->identitasNumber,
                    'nama_perusahaan'       => ucwords($request->nama_perusahaan),
                    'alamat'                => ucwords($request->billing_address),
                    'shipping_address'      => ucwords($shipping_address),
                    'telepon'               => $request->telepon,
                    'email'                 => $request->email,
                    'npwp'                  => $request->npwp,
                    'status'                => 1,

                    ]);
            $han->save();

            Toastr::success('Kontak berhasil ', 'Success');
            return redirect('customer/list');
        } catch (\Exception $e) {
            \Log::error($e);
            Toastr::error('Kontak gagal ', 'Error');
            return redirect()->back();
        }

    }

    public function customerEdit($id)
    {
        $bar = Customer::where('kode',$id)->first();
        $judul = 'Edit Kontak';
        return view('customer.edit',compact('bar','judul'));
    }

    public function customerShow($id)
    {
        $bar = Customer::where('kode',$id)->first();
        $judul = 'Edit Kontak';
        return view('customer.show',compact('bar','judul'));
    }

    public function customerUpdateRecord(Request $request)
    {

        $request->validate([
            'gelar'             => 'required|string',
            'full_name'         => 'required|string',
            'identitas'         => 'required|string',
            'identitasNumber'   => 'required|string',
            'email'             => 'required|string',
            'nama_perusahaan'   => 'required|string',
            'telepon'           => 'required|string',
            'npwp'              => 'required|string',
            'billing_address'   => 'required|string',

        ]);

        $ice_detail = Customer::where('kode', $request->kode)->firstOrFail();

        try {

            $shipping_address = empty($request->shipping_address) ? $request->billing_address : $request->shipping_address;

            $ice_detail->update([
                $ice_detail->gelar              = $request->gelar,
                $ice_detail->nama_customer      = ucwords($request->full_name),
                $ice_detail->identitas          = Str::upper($request->identitas),
                $ice_detail->identitasNumber    = $request->identitasNumber,
                $ice_detail->nama_perusahaan    = ucwords($request->nama_perusahaan),
                $ice_detail->alamat             = ucwords($request->billing_address),
                $ice_detail->shipping_address   = ucwords($shipping_address),
                $ice_detail->telepon            = $request->telepon,
                $ice_detail->email              = $request->email,
                $ice_detail->npwp               = $request->npwp,

            ]);

               Toastr::success('Customer Diupdate', 'Success');
               return redirect('customer/list');
            } catch (\Exception $e) {
                \Log::error($e); // Log the error
                Toastr::error('Customer Diupdate', 'Error');
                return redirect()->back();

            }

    }

    public function customerDeleteRecord(Request $request)
    {
        try {
            // dd($request->id_delete);
            $syarat = Customer::where('kode',$request->id_delete)->firstOrFail();
            $syarat->status = 0;
            $syarat->update();


            Toastr::success('Customer di hapus', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error($e); // Log the error
            Toastr::error('Customer Dihapus', 'Error');
            return redirect()->back();
        }
    }

}
