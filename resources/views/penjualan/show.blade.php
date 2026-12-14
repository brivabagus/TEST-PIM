@extends('layouts.master')
@section('content')

<style>
    .summary-spacing td {
        height: 20px;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
    }
</style>

<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu pt-[calc(theme('spacing.header')_*_1)] pb-5 px-4">
    <div class="container-fluid mx-auto">
        {{-- HEADER --}}
        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">{{ $judul }}</h5>
            </div>

            <ul class="flex items-center gap-2 text-sm">
                <li class="text-slate-400">Penjualan</li>
                <li class="text-slate-700">Show {{ $judul }}</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 gap-5 mb-5 xl:grid-cols-12">
            <div class="xl:col-span-2">
                <h5 class="text-16">Show {{ $judul }}</h5>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                        <div class="xl:col-span-4">
                            <label class="inline-block mb-2 text-base font-medium">
                                ID Penjualan
                            </label>
                            <input type="text" name="no_penjualan" id="no_penjualan" class="form-input w-full" value="{{ $data->no_penjualan }}" readonly>
                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Gelar
                            </label>
                            <input type="text" name="gelar" id="gelar" class="form-input w-full" value="{{ $data->gelar }}" readonly>

                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Customer
                            </label>
                            <input type="text" name="customer" id="customer" class="form-input w-full" value="{{ $data->nama_customer }}" readonly>

                        </div>

                        <div class="xl:col-span-12">
                            <label class="inline-block mb-2 text-base font-medium">
                                Pesan
                            </label>
                            <textarea class="form-input w-full" name="pesan" id="pesan" rows="3" placeholder="Contoh: Pembayaran 50% sebelum kirim">{{$data->keterangan}}</textarea>
                        </div>
                        <div class="xl:col-span-4">
                            <label class="inline-block mb-2 text-base font-medium">
                                Syarat Pembayaran
                            </label>
                            <input type="text" name="customer" id="customer" class="form-input w-full" value="{{ $data->nama_bayar }}" readonly>
                        </div>
                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Tgl. Transaksi
                            </label>
                            <input type="text" id="tgl_permintaan" name="tgl_permintaan" class="form-input w-full" data-provider="flatpickr" value="{{ $data->tanggal }}" readonly>
                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Tgl. Due Date
                            </label>
                            <input type="text" id="tgl_tempo" name="tgl_tempo" class="form-input w-full" data-provider="flatpickr" value="{{ $data->tanggal_tempo }}" readonly>
                        </div>
                        @php
                             if($data->typeDiskon == 0){
                                $namaR = 'Nominal (Rp)';
                             }
                             else {
                                $namaR = 'Persen (%)';
                             }
                       @endphp
                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Type Diskon
                            </label>
                            <input type="text" name="ppn" id="ppn" class="form-input w-full" value="{{$namaR}}" readonly>
                        </div>
                       @php
                             if($data->typeDiskon == 1){
                                $nama = 'Persentase Diskon';
                             }
                             else {
                                $nama = 'Nominal Diskon';
                             }
                       @endphp
                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                {{$nama}}
                            </label>
                            <input type="text" name="ppn" id="ppn" class="form-input w-full" value="{{ $data->nilaiDiskon }}" readonly>
                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                PPN 12%
                            </label>
                            <input type="text" name="ppn" id="ppn" class="form-input w-full" value="{{ $data->persen }}" readonly>
                        </div>

                    </div><br>



                        <table id="tableDetailPenjualan" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2 border">No</th>
                                    <th class="px-3 py-2 border">Nama Barang</th>
                                    <th class="px-3 py-2 border">Jumlah</th>
                                    <th class="px-3 py-2 border">Deskripsi</th>
                                    <th class="px-3 py-2 border">Satuan</th>
                                    <th class="px-3 py-2 border">Harga</th>
                                    <th class="px-3 py-2 border">Diskon (Rp)</th>
                                    <th class="px-3 py-2 border">Berat (Kg)</th>
                                    <th class="px-3 py-2 border">Kubikasi (M3)</th>
                                    <th class="px-3 py-2 border">Jumlah</th>
                                </tr>
                            </thead>

                            <tbody id="invoiceTable">
                                @foreach($detail as $key => $employee)
                                    <tr class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                        <td>{{ ++$key }}</td>
                                        <td class="id">{{ $employee->nama_produk }}</td>
                                        <td class="tanggal">{{ $employee->qty }}</td>
                                        <td class="no_penjualan">{{ $employee->deskripsi }}</td>
                                        <td class="email">{{ $employee->satuan }}</td>
                                        <td class="npwp">{{ number_format($employee->harga_satuan, 2) }}</td>
                                        <td class="npwp">{{ $employee->diskon }}</td>
                                        <td class="npwp">{{ $employee->berat_kg }}</td>
                                        <td class="npwp">{{ $employee->volume_m3 }}</td>
                                        <td class="npwp">{{ number_format($employee->harga, 2) }}</td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    <div class="flex justify-end w-full mt-4">
                        <div class="w-2/5">
                            <table class="w-full border-collapse">

                                <tbody id="summaryRows">
                                    <tr>
                                        <td class="border px-3 py-2">Subtotal</td>
                                        <td class="border px-3 py-2">
                                            <input type="text" name="subTotale"
                                                class="form-input w-full border-none text-right"
                                                value="{{ number_format($data->total_harga, 2, ',', '.') }}"
                                                readonly>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border px-3 py-2">Diskon Global</td>
                                        <td class="border px-3 py-2">
                                            <input type="text" name="diskon" id="diskon"
                                                class="form-input w-full border-none text-right"
                                                value="{{number_format($data->diskon_global, 2)}}"
                                                readonly>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border px-3 py-2">DPP</td>
                                        <td class="border px-3 py-2">
                                            <input type="text" name="dpp" id="dpp"
                                                class="form-input w-full border-none text-right"
                                                value="{{number_format($data->total_dpp, 2)}}"
                                                readonly>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border px-3 py-2">PPN</td>
                                        <td class="border px-3 py-2">
                                            <input type="text" name="ppn" id="ppn"
                                                class="form-input w-full border-none text-right"
                                                value="{{ number_format($data->nilai_ppn, 2, ',', '.') }}"
                                                readonly>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border px-3 py-2">Uang Muka</td>
                                        <td class="border px-3 py-2">
                                            <input type="text" name="dp" id="dp"
                                                class="form-input w-full text-right"
                                                value="{{ number_format($data->dp, 2, ',', '.') }}"
                                                min="0" step="any">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border px-3 py-2 font-semibold">
                                            Total Tagihan
                                        </td>
                                        <td class="border px-3 py-2">
                                            <input type="text" name="totalAmount"
                                                class="form-input w-full border-none font-semibold text-right"
                                                value="{{ number_format($data->sisa_tagihan, 2, ',', '.') }}"
                                                readonly>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                    <br>
                        <table id="tableExpedisi" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2 border">No</th>
                                    <th class="px-3 py-2 border">Nama Expedisi</th>
                                    <th class="px-3 py-2 border">Tarif Kg</th>
                                    <th class="px-3 py-2 border">tarif M3</th>
                                    <th class="px-3 py-2 border">Biaya Kg</th>
                                    <th class="px-3 py-2 border">Biaya M3</th>
                                    <th class="px-3 py-2 border">Total Biaya</th>

                                </tr>
                            </thead>

                            <tbody id="invoiceTable">
                                @foreach($expedisi as $key => $employee)
                                    <tr class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                        <td>{{ ++$key }}</td>
                                        <td class="id">{{ $employee->nama_ekspedisi }}</td>
                                        <td class="tanggal">{{ number_format($employee->tarif_kg, 2) }}</td>
                                        <td class="no_penjualan">{{ number_format($employee->tarif_m3, 2) }}</td>
                                        <td class="email">{{ number_format($employee->biaya_berdasarkan_kg, 2) }}</td>
                                        <td class="npwp">{{ number_format($employee->biaya_berdasarkan_m3, 2) }}</td>
                                        <td class="npwp">{{ number_format($employee->biaya_dipakai, 2) }} {{$employee->dasar_perhitungan}}</td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    <div class="grid grid-cols-1 gap-3 mt-5 md:grid-cols-3">
                        <div class="p-3 border rounded">
                            <div class="text-sm text-slate-500">Total Berat</div>
                            <strong>
                                <span>{{$data->total_berat_kg}}</span> KG
                            </strong>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="text-sm text-slate-500">Total Kubikasi</div>
                            <strong>
                                <span>{{$data->total_volume_m3}}</span> M3
                            </strong>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="text-sm text-slate-500">Total Biaya Ekpedisi</div>
                            <strong>
                                Rp. <span>{{number_format($data->total_biaya_ekspedisi, 2)}}</span>
                            </strong>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="text-sm text-slate-500">Cost Rasio</div>
                            <strong>
                                <span>{{$data->cost_ratio}}</span> %
                            </strong>
                        </div>

                    </div>

                    <input type="hidden" name="totalBerat" id="totalBerat" value="0">
                    <input type="hidden" name="totalKubikasi" id="totalKubikasi" value="0">
                    <input type="hidden" name="biaya_ekspedisi" id="biayaEkspedisi" value="0">


                    <div class="flex justify-end gap-2 mt-5">
                        <a href="{{ route('penjualan/list') }}"
                            class="text-black bg-slate-200 btn">
                            Kembali
                        </a>
                        <!-- <button type="submit"
                            class="text-white btn bg-custom-500">
                            <i data-lucide="save" class="inline-block mr-1 size-4"></i>
                            Simpan
                        </button> -->
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('script')
<script>
    $(document).ready(function () {
        // Tabel Detail Penjualan
        $('#tableDetailPenjualan').DataTable({
            pagingType: 'full_numbers',
            responsive: true,
            autoWidth: false,
            ordering: false,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        // Tabel Kedua
        $('#tableExpedisi').DataTable({
            paging: false,
            searching: false,
            info: false,
            ordering: false,
            autoWidth: false
        });

    });
</script>
@endsection

@endsection
