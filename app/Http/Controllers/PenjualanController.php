<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Customer;
use App\Models\MasterProduk;
use App\Models\SyrtByr;
use App\Models\MasterEkspedisi;
use App\Models\PenjualanDetail;
use App\Models\SuratPesananEkspedisi;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class PenjualanController extends Controller
{
    public function penjualanList()
    {
        $pjl = Penjualan::join('customer','customer.id','=','penjualan.customer_id')
                ->where('penjualan.status','!=',2)
                ->select(
                    'penjualan.*',
                    'customer.nama_customer as namacus',
                    'customer.shipping_address as alamatKirim',
                    'penjualan.kode as kode_jual',
                )->get();

        $judul ='Pemesanan';
        return view('penjualan.index', compact('pjl', 'judul'));
    }

    public function penjualanCreate()
    {
        $cst = Customer::where('status', 1)->get();
        $prod = MasterProduk::where('status',1)->get();
        $judul ='Penjualan';
        $kd = Str::upper(Str::random(8));
        $syrt = SyrtByr::where('aktif', 1)->get();
        $tanggal = now();

        //generate no penjualan
        $noPenjualan = Penjualan::generateNoPenjualan(
            $tanggal
        );
        $expedisi = MasterEkspedisi::where('status',1)->get();

        return view('penjualan.create', compact('cst','prod','judul','kd','noPenjualan', 'syrt','expedisi'));
    }

    public function penjualanSaveRecord(Request $request)
    {


        DB::beginTransaction();

        try {

            $toNumber = function ($value) {
                if ($value === null || $value === '') {
                    return 0;
                }

                if (is_numeric($value)) {
                    return (float) $value;
                }

                $value = trim((string) $value);

                // Format Indonesia: 1.234,56
                if (str_contains($value, ',') && str_contains($value, '.')) {
                    if (strrpos($value, ',') > strrpos($value, '.')) {
                        $value = str_replace('.', '', $value);
                        $value = str_replace(',', '.', $value);
                    } else {
                        $value = str_replace(',', '', $value);
                    }
                } elseif (str_contains($value, ',')) {
                    $value = str_replace(',', '.', $value);
                }

                return (float) $value;
            };

        /* ================= DATA TOTAL ================= */

        $totalBerat = $toNumber($request->totalBerat);
        $totalKubikasi = $toNumber($request->totalKubikasi);

        // DPP diambil dari hasil perhitungan JavaScript
        $dpp = $toNumber($request->total_dpp);

        /* ================= HITUNG EKSPEDISI ================= */

        $totalBiayaEkspedisi = 0;
        $detailEkspedisi = [];

        $ekspedisiIds = $request->expedisi ?? [];

        if (!empty($ekspedisiIds)) {

            $masterEkspedisi = DB::table('master_ekspedisi')
                ->whereIn('id', $ekspedisiIds)
                ->get();

            if ($masterEkspedisi->count() != count(array_unique($ekspedisiIds))) {
                throw new \Exception('Data ekspedisi tidak valid.');
            }

            foreach ($masterEkspedisi as $ekspedisi) {

                $tarifKg = $ekspedisi->tarif_kg;
                $tarifM3 = $ekspedisi->tarif_m3;

                $biayaKg = null;
                $biayaM3 = null;
                $biayaDipakai = 0;
                $dasarPerhitungan = '';

                // Hitung biaya berdasarkan KG
                if ($tarifKg !== null) {
                    $biayaKg = $totalBerat * (float) $tarifKg;
                }

                // Hitung biaya berdasarkan M3
                if ($tarifM3 !== null) {
                    $biayaM3 = $totalKubikasi * (float) $tarifM3;
                }

                // Tentukan biaya yang digunakan
                if ($biayaKg !== null && $biayaM3 !== null) {

                    if ($biayaKg >= $biayaM3) {
                        $biayaDipakai = $biayaKg;
                        $dasarPerhitungan = 'KG';
                    } else {
                        $biayaDipakai = $biayaM3;
                        $dasarPerhitungan = 'M3';
                    }

                } elseif ($biayaKg !== null) {

                    $biayaDipakai = $biayaKg;
                    $dasarPerhitungan = 'KG';

                } elseif ($biayaM3 !== null) {

                    $biayaDipakai = $biayaM3;
                    $dasarPerhitungan = 'M3';

                } else {

                    throw new \Exception(
                        'Tarif KG dan M3 ekspedisi ' .
                        $ekspedisi->nama_ekspedisi .
                        ' belum diisi.'
                    );

                }

                $totalBiayaEkspedisi += $biayaDipakai;

                $detailEkspedisi[] = [
                    'master_ekspedisi_id' => $ekspedisi->id,
                    'nama_ekspedisi' => $ekspedisi->nama_ekspedisi,
                    'tarif_kg' => $tarifKg,
                    'tarif_m3' => $tarifM3,
                    'biaya_berdasarkan_kg' => $biayaKg,
                    'biaya_berdasarkan_m3' => $biayaM3,
                    'biaya_dipakai' => $biayaDipakai,
                    'dasar_perhitungan' => $dasarPerhitungan,
                ];
            }
        }

        /* ================= HITUNG COST RATIO ================= */

        $costRatio = 0;

        if ($dpp > 0) {
            $costRatio = ($totalBiayaEkspedisi / $dpp) * 100;
        }

        $totalBiayaEkspedisi = round($totalBiayaEkspedisi, 2);
        $costRatio = round($costRatio, 2);

        // dd($costRatio);

            /* ================= SIMPAN HEADER ================= */

            [$idPembayaran, $durasi] = explode(':', $request->syrtbyr_id);
            $headerId = DB::table('penjualan')->insertGetId([
                'kode'              => Str::upper($request->kode),
                'no_penjualan'      => Str::upper($request->no_penjualan),
                'customer_id'       => $request->customer,
                'tanggal'           => $request->tgl_permintaan,
                'tanggal_tempo'     => $request->tgl_tempo,
                'id_pembayaran'     => $idPembayaran,
                'keterangan'        => $request->pesan,
                'typeDiskon'        => $request->typeDiskon,
                'nilaiDiskon'       => $request->nilaiDiskon ?? 0,
                'total_harga'       => str_replace(',', '.', str_replace('.', '', $request->subTotale ?? 0)),
                'diskon_global'     => round($toNumber($request->diskon_global), 2) ?? 0,
                'total_dpp'         => round($toNumber($request->total_dpp), 2) ?? 0,
                'persen'            => 12,
                'nilai_ppn'         => round($toNumber($request->ppn), 2),
                'dp'               => ($request->dp ?? 0),
                'sisa_tagihan'     => str_replace(',', '.', str_replace('.', '', $request->totalAmount ?? 0)),
                'status'           => 0,
                'total_berat_kg'   => $request->totalBerat ?? 0,
                'total_volume_m3'  => $request->totalKubikasi ?? 0,
                'total_biaya_ekspedisi' => $totalBiayaEkspedisi ?? 0,
                'cost_ratio'       => $costRatio ?? 0,
                'created_at'       => now(),
                'updated_at'       => now(),

            ]);

            /* ================= SIMPAN DETAIL ================= */
            $produks = $request->produk ?? [];

            foreach ($produks as $i => $kodeProduk) {
                $nama = MasterProduk::where('kode','LIKE','%'.$kodeProduk.'%')->value('deskripsi');

                DB::table('penjualan_detail')->insert([
                    'penjualan_id'    => Str::upper($request->kode),
                    'kode_produk'     => $kodeProduk,
                    'nama_produk'     => $nama,
                    'qty'             => round($toNumber($request->qty_minta[$i] ?? 0), 2),
                    'satuan'          => $request->satuan[$i],
                    'harga_satuan'    => round($toNumber($request->harga_satuan[$i] ?? 0), 2),
                    'harga'           => round($toNumber($request->jumlah[$i] ?? 0), 2),
                    'diskon'          => round($toNumber($request->diskon[$i] ?? 0), 2),
                    'berat_kg'        => round($toNumber($request->berat_kg[$i]), 2) ?? 0,
                    'volume_m3'       => round($toNumber($request->volume_m3[$i]), 2) ?? 0,
                    'deskripsi'       => $request->deskripsi[$i] ?? '-',
                    'created_at'      => now(),
                    'updated_at'      => now(),

                ]);

            }

            foreach ($detailEkspedisi as $detail) {

                DB::table('surat_pesanan_ekspedisi')->insert([
                    'surat_pesanan_id' => $headerId,

                    'master_ekspedisi_id' => $detail['master_ekspedisi_id'],
                    'nama_ekspedisi' => $detail['nama_ekspedisi'],
                    'tarif_kg' => $detail['tarif_kg'],
                    'tarif_m3' => $detail['tarif_m3'],
                    'biaya_berdasarkan_kg' => $detail['biaya_berdasarkan_kg'],
                    'biaya_berdasarkan_m3' => $detail['biaya_berdasarkan_m3'],
                    'biaya_dipakai' => $detail['biaya_dipakai'],
                    'dasar_perhitungan' => $detail['dasar_perhitungan'],

                    'created_at' => now(),
                    'updated_at' => now(),

                ]);
            }


            DB::commit();

            Toastr::success('Penjualan berhasil', 'Success');
            return redirect()->route('penjualan/list');


        } catch (\Exception $e) {
            DB::rollBack();
              \Log::error($e);
            Toastr::error('Penjualan gagal', 'Error');
            return redirect()->back();

        }


    }


    public function penjualanShow($id)
    {
        $data = Penjualan::join('customer','customer.id','=','penjualan.customer_id')
                        ->join('syrt_byr','syrt_byr.id','=','penjualan.id_pembayaran')
                        ->select(
                            'penjualan.*',
                            'customer.*',
                            'syrt_byr.*',
                            'penjualan.id as penjualan_no',
                        )
                        ->where('penjualan.kode',$id)->first();
        $detail = PenjualanDetail::where('penjualan_id',$id)->get();
        $expedisi = SuratPesananEkspedisi::where('surat_pesanan_id',$data->penjualan_no)->get();
        // dd($data->penjualan_no);
        $judul = 'Pemesanan';
        return view('penjualan.show', compact('data','detail','expedisi','judul'));
    }

}
