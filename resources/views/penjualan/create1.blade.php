@extends('layouts.master')
@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
            <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                    <div class="grow">
                        <h5 class="text-16">{{$judul}}</h5>
                    </div>
                    <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                        <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                            <a href="#" class="text-slate-400 dark:text-zink-200">Purchase request</a>
                        </li>
                        <li class="text-slate-700 dark:text-zink-100">
                            Create {{$judul}}
                        </li>
                    </ul>
                </div>
                <div class="grid items-center grid-cols-1 gap-5 mb-5 xl:grid-cols-12">
                    <div class="xl:col-span-2">
                        <h5 class="text-16">Create {{$judul}}</h5>
                    </div><!--end col-->
                    <div class="xl:col-span-3 xl:col-start-10">
                        <div class="flex justify-end gap-2">
                        </div>
                    </div>
                </div><!--end grid-->

                <div class="card">
                    <div class="card-body">
                        <form action="{{route('penjualan/save')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">

                               <div class="xl:col-span-4">
                                    <label for="no_penjualanInput" class="inline-block mb-2 text-base font-medium">ID Penjualan</label>
                                    <input type="text" name="no_penjualan" id="no_penjualan" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="kode"value ="{{$noPenjualan}}"readonly>
                                    <input type="hidden" name="kode" id="kode" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="kode" value ="{{$kd}}" readonly>
                                </div><!--end col-->

                                <div class="xl:col-span-3">
                                    <label for="customer" class="inline-block mb-2 text-base font-medium">Customer</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-choices="" name="customer" id="customer">
                                        <option value="">Pilih Customer</option>
                                        @foreach($cst as $key => $ak)
                                        <option value="{{ $ak->id }}">{{ $ak->nama_customer }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="xl:col-span-4">
                                    <label for="expedisi" class="inline-block mb-2 text-base font-medium">
                                        Ekspedisi (Bisa lebih dari satu)
                                    </label>

                                    <select
                                        class="form-input"
                                        data-choices=""
                                        name="expedisi[]"
                                        id="expedisi"
                                        multiple
                                    >
                                        @foreach($expedisi as $ak)
                                            <option
                                                value="{{ $ak->id }}"
                                                data-tarif-kg="{{ $ak->tarif_kg ?? '' }}"
                                                data-tarif-m3="{{ $ak->tarif_m3 ?? '' }}"
                                            >
                                                {{ $ak->nama_ekspedisi }}
                                                (KG: {{ $ak->tarif_kg !== null ? number_format($ak->tarif_kg, 0, ',', '.') : '-' }}
                                                | M3: {{ $ak->tarif_m3 !== null ? number_format($ak->tarif_m3, 0, ',', '.') : '-' }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <small class="text-slate-500">
                                        Pilih satu atau beberapa ekspedisi untuk proses pengiriman/transit.
                                    </small>

                                    {{-- Daftar ekspedisi yang dipilih --}}
                                    <div id="daftarEkspedisi" class="mt-3 space-y-2"></div>
                                </div>

                                <div class="xl:col-span-12">
                                    <label for="pesan" class="inline-block mb-2 text-base font-medium">Pesan</label>
                                    <textarea class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="e.g pembayaran 50% sebelum kirim" name="pesan" id="pesan" rows="3"></textarea>
                                </div><!--end col-->

                                <div class="xl:col-span-4">
                                    <label for="syaratInput" class="inline-block mb-2 text-base font-medium">Syarat Pembayaran</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-choices=""  name="syrtbyr_id" id="syrtbyr_id">
                                      <option value="">Pilih Syarat bayar </option>
                                        @foreach($syrt as $key => $ak)
                                                <option value="{{ $ak->id }}:{{ $ak->durasi }}">{{ $ak->nama_bayar }}</option>
                                            @endforeach

                                      </select>
                                </div><!--end col-->
                                <div class="xl:col-span-3">
                                    <label for="tgl_permintaan" class="inline-block mb-2 text-base font-medium">Tgl. Transaksi</label>
                                    <input type="text" id="tgl_permintaan" name="tgl_permintaan" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="tanggal transaksi" data-provider="flatpickr"  readonly="readonly" value="{{ now()->format('Y-m-d') }}">
                                </div><!--end col-->

                                 <div class="xl:col-span-3">
                                    <label for="tgl_tempo" class="inline-block mb-2 text-base font-medium">Tgl. Due Date</label>
                                    <input type="text" id="tgl_tempo" name="tgl_tempo" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="tanggal tempo" data-provider="flatpickr"  readonly="readonly">
                                </div><!--end col-->

                                <div class="xl:col-span-4">
                                    <label for="typeDiskon" class="inline-block mb-2 text-base font-medium">Type Diskon</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-choices="" name="typeDiskon" id="typeDiskon">
                                        <option value="">Pilih Tipe Diskon</option>
                                        <option value="1">Persen (%)</option>
                                        <option value="2">Nominal (Rp)</option>
                                    </select>
                                </div>
                                <div class="xl:col-span-3 hidden" id="wrapNilaiDiskon">
                                    <label for="nilaiDiskonInput" class="inline-block mb-2 text-base font-medium">Diskon</label>
                                    <input type="number" name="nilaiDiskon" id="nilaiDiskon" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="nilai Diskon">

                                </div><!--end col-->

                               <div class="xl:col-span-3">
                                    <label for="typePPN" class="inline-block mb-2 text-base font-medium">PPN 12%</label>
                                    <select class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" data-choices="" name="typePPN" id="typePPN">
                                        <option value="">Pilih Tipe PPN</option>
                                        <option value="1">Tidak</option>
                                        <option value="2">Ya</option>
                                        <option value="3">Include</option>
                                    </select>
                                </div>
                            </div><!--end grid-->






                            <h6 class="my-5 underline text-16"></h6>
                            <button type="button" onclick="openModal('modalBarang')"
                                class="px-3 py-2 text-black bg-green-300 rounded hover:bg-sky-300">
                                + Tambah Barang
                            </button>
                            <br><br>
                            <!-- Tabel utama -->
                            <div class="overflow-x-auto">
                                <table class="w-full whitespace-nowrap">
                                    <thead>
                                        <tr>
                                            <th class="px-3.5 py-2.5 border">Nama Barang</th>
                                            <th class="px-3.5 py-2.5 border">Jumlah</th>
                                            <th class="px-3.5 py-2.5 border">Deskripsi</th>
                                            <!-- <th class="px-3.5 py-2.5 border">Quantity</th> -->
                                            <th class="px-3.5 py-2.5 border">Satuan</th>
                                            <th class="px-3.5 py-2.5 border">Harga</th>
                                            <th class="px-3.5 py-2.5 border">Diskon (Rp)</th>
                                            <th class="px-3.5 py-2.5 border">Jumlah</th>
                                            <th class="px-3.5 py-2.5 border w-20">Aksi</th>
                                        </tr>
                                    </thead>
                                     <tbody id="invoiceTable">
                                        {{-- CREATE MODE → KOSONG --}}
                                    </tbody>



                                    <tbody id="summaryRows" class="before:block before:h-3">
                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">Sub Total</td>
                                            <td>
                                                <input type="text" name="subTotale" id="subTotale"
                                                    class="form-input border-none" readonly>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">Diskon Global (Rp)</td>
                                            <td>
                                                <input type="text" name="itemDiscounts" id="itemDiscounts"
                                                    class="form-input border-none" readonly>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">DPP</td>
                                            <td>
                                                <input type="text" id="totalDppDisplay"
                                                    class="form-input border-none" readonly>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">PPN</td>
                                            <td>
                                                <input type="text" name="ppn" id="ppn"
                                                    class="form-input border-none" readonly>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">Uang Muka</td>
                                            <td>
                                                <input type="text" name="dp" id="dp"
                                                    class="form-input border-none" value="0">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">Biaya Ekspedisi</td>
                                            <td>
                                                <input type="text" id="Shipping"
                                                    class="form-input border-none" value="0" readonly>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5">Cost Ratio (%)</td>
                                            <td>
                                                <input type="text" id="costRatio"
                                                    class="form-input border-none" value="0%" readonly>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="border-b px-3.5 py-2.5 font-semibold">Total Tagihan</td>
                                            <td>
                                                <input type="text" name="totalAmount" id="totalAmount"
                                                    class="form-input border-none font-semibold" readonly>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>

                            <input type="hidden" name="totalBerat" id="totalBerat" value="0">
                            <input type="hidden" name="totalKubikasi" id="totalKubikasi" value="0">
                            <input type="hidden" name="biaya_ekspedisi" id="biayaEkspedisi" value="0">

                            <div>
                                Total Berat:
                                <span id="totalBeratText">0</span> KG
                            </div>

                            <div>
                                Total Kubikasi:
                                <span id="totalKubikasiText">0</span> M3
                            </div>

                            <div>
                                Biaya Ekspedisi:
                                <span id="biayaEkspedisiText">0</span>
                            </div>




                            <div class="flex justify-end gap-2 mt-5">
                               <a href="{{route('penjualan/list')}}" class="text-black-500 bg-slate-200 btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-700 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10"><i data-lucide="x" class="inline-block mr-1 size-4"></i> Kembali</a>
                               <button type="submit" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i data-lucide="save" class="inline-block mr-1 size-4"></i> <span class="align-middle">Simpan</span></button>
                            </div>
                        </form>
                    </div>
                </div><!--end card-->

            </div>
            <!-- container-fluid -->
</div>

<!-- Modal Pilih Barang -->
<div id="modalBarang" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
    <div class="max-w-5xl w-full md:w-[90rem] bg-white shadow rounded-md dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b dark:border-zink-500">
            <h5 class="text-16">Pilih Barang</h5>
            <button data-modal-close="modalBarang"
                class="transition-all duration-200 ease-linear text-slate-400 hover:text-red-500">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
            <table class="table table-bordered w-full" id="tabelBarang">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="p-2">No</th>
                        <th class="p-2">Nama Barang</th>
                        <th class="p-2">konversi</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prod as $i => $produk)
                    <tr class="border-b">
                        <td class="p-2">{{ $i+1 }}</td>
                        <td class="p-2">{{ $produk->deskripsi }}</td>
                        <td class="p-2">{{ $produk->konversi }} {{$produk->satuan}}</td>
                        <td class="p-2">
                            <button type="button" class="btn btn-sm bg-green-400 text-white pilih-barang"
                                data-kode="{{ $produk->kode }}"
                                data-nama="{{ $produk->deskripsi }}"
                                data-satuan-dasar="{{ $produk->satuan }}"
                                data-satuan-karton="{{ $produk->satuan_kubikasi }}"
                                data-konversi="{{ $produk->konversi }}"
                                data-harga-dasar="{{ $produk->harga_satuan }}"
                                data-weight="{{ $produk->weight_kg_karton }}"
                                data-volume="{{ $produk->volume_m3_karton }}">
                                Tambahkan
                            </button>>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>





@section('script')
<script>
    $(document).on('change', '#typeDiskon', function () {
        let val = $(this).val();

        if (val == '1') {
            // Persen → tampilkan
            $('#wrapNilaiDiskon').removeClass('hidden');
        } else {
            // Nominal / kosong → sembunyikan
            $('#wrapNilaiDiskon').addClass('hidden');
            $('#nilaiDiskon').val('');
        }
    });
</script>

<!-- syarat bayar -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const paymentDuration = document.getElementById('syrtbyr_id');
        const inputDate = document.getElementById('tgl_permintaan');
        const dueDateInput = document.getElementById('tgl_tempo');

        paymentDuration.addEventListener('change', handleSyaratBayar);

        function handleSyaratBayar() {
            let val = paymentDuration.value;  // contoh "5:0" atau "3:14"

            if (!val.includes(':')) return;

            let id = parseInt(val.split(':')[0]);     // ambil ID
            let duration = parseInt(val.split(':')[1]); // ambil durasi

            // ==== ENABLE INPUT JIKA ID = 5 ====
            if (id === 5) {
                dueDateInput.removeAttribute('disabled');
            } else {
                dueDateInput.setAttribute('readonly', true);
            }

            // ==== HITUNG TGL JATUH TEMPO ====
            let tgl = inputDate.value;
            if (!tgl || isNaN(duration)) return;

            let selectedDate = new Date(tgl);
            selectedDate.setDate(selectedDate.getDate() + duration);

            dueDateInput.value = selectedDate.toISOString().split('T')[0];
        }

        // jalankan saat pertama load
        handleSyaratBayar();
    });
</script>




<script>
    /* =====================================================
       1. MODAL
    ===================================================== */

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    document.addEventListener('click', function(e) {
        let closeButton = e.target.closest('[data-modal-close]');

        if (closeButton) {
            closeModal(closeButton.dataset.modalClose);
        }
    });


    /* =====================================================
       2. HELPER ANGKA
    ===================================================== */

    function angka(nilai) {
        if (nilai === null || nilai === undefined || nilai === '') {
            return 0;
        }

        let hasil = parseFloat(nilai);

        return isNaN(hasil) ? 0 : hasil;
    }

    function formatRupiah(nilai) {
        return angka(nilai).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function tampilkan(selector, nilai) {
        $(selector).text(formatRupiah(nilai));
    }


    /* =====================================================
       3. HITUNG JUMLAH PER BARANG
    ===================================================== */

    function hitungRow(row) {

        let qty = angka(row.find('.qty').val());

        let harga = angka(row.find('.harga').val());

        let diskon = angka(row.find('.diskon').val());

        let jumlah = (qty * harga) - diskon;

        if (jumlah < 0) {
            jumlah = 0;
        }

        row.find('.jumlah-text').text(formatRupiah(jumlah));

        row.find('input[name="jumlah[]"]').val(jumlah);

        return jumlah;
    }


    /* =====================================================
       4. HITUNG SUBTOTAL BARANG
    ===================================================== */

    function hitungSubtotal() {

        let subtotal = 0;

        $('#invoiceTable tr.item').each(function() {

            let row = $(this);

            subtotal += hitungRow(row);

        });

        return subtotal;
    }


    /* =====================================================
       5. HITUNG BERAT DAN KUBIKASI
    ===================================================== */

    function hitungBeratKubikasi() {

        let totalBerat = 0;

        let totalKubikasi = 0;

        $('#invoiceTable tr.item').each(function() {

            let row = $(this);

            let qty = angka(row.find('.qty').val());

            let satuan = row.find('.satuan').val();

            let satuanDasar = String(row.data('satuan-dasar') || '');

            let satuanKarton = String(row.data('satuan-karton') || '');

            let konversi = angka(row.data('konversi')) || 1;

            let beratPerKarton = angka(row.data('weight'));

            let volumePerKarton = angka(row.data('volume'));

            let jumlahKarton = 0;

            /*
             * Jika satuan yang dipilih adalah satuan karton:
             * jumlah karton = qty
             *
             * Jika satuan yang dipilih adalah satuan dasar:
             * jumlah karton = qty / konversi
             */

            if (String(satuan) === satuanKarton && satuanKarton !== '') {

                jumlahKarton = qty;

            } else if (String(satuan) === satuanDasar) {

                jumlahKarton = qty / konversi;

            }

            totalBerat += jumlahKarton * beratPerKarton;

            totalKubikasi += jumlahKarton * volumePerKarton;

        });

        return {
            totalBerat: totalBerat,
            totalKubikasi: totalKubikasi
        };
    }


    /* =====================================================
       6. HITUNG BIAYA EKSPEDISI
    ===================================================== */

    function hitungBiayaEkspedisi() {

        let data = hitungBeratKubikasi();

        let totalBiayaEkspedisi = 0;

        $('#expedisi option:selected').each(function() {

            let tarifKg = angka($(this).attr('data-tarif-kg'));

            let tarifM3 = angka($(this).attr('data-tarif-m3'));

            let biayaKg = null;

            let biayaM3 = null;

            /*
             * Hitung berdasarkan KG
             */

            if (tarifKg > 0) {

                biayaKg = data.totalBerat * tarifKg;

            }

            /*
             * Hitung berdasarkan M3
             */

            if (tarifM3 > 0) {

                biayaM3 = data.totalKubikasi * tarifM3;

            }

            let biayaDipakai = 0;

            /*
             * Jika tarif KG dan M3 tersedia,
             * pilih biaya yang lebih besar.
             */

            if (biayaKg !== null && biayaM3 !== null) {

                biayaDipakai = Math.max(biayaKg, biayaM3);

            } else if (biayaKg !== null) {

                biayaDipakai = biayaKg;

            } else if (biayaM3 !== null) {

                biayaDipakai = biayaM3;

            }

            totalBiayaEkspedisi += biayaDipakai;

        });


        /*
         * Simpan hasil perhitungan
         */

        $('#totalBerat').val(data.totalBerat);

        $('#totalKubikasi').val(data.totalKubikasi);

        $('#biayaEkspedisi').val(totalBiayaEkspedisi);


        /*
         * Tampilkan hasil
         */

        tampilkan('#totalBeratText', data.totalBerat);

        tampilkan('#totalKubikasiText', data.totalKubikasi);

        tampilkan('#biayaEkspedisiText', totalBiayaEkspedisi);

        return totalBiayaEkspedisi;
    }


    /* =====================================================
       7. HITUNG DISKON GLOBAL
    ===================================================== */

    function hitungDiskonGlobal(subtotal) {

        let tipeDiskon = $('#typeDiskon').val();

        let nilaiDiskon = angka($('#nilaiDiskon').val());

        let diskonGlobal = 0;

        /*
         * 1 = Persentase
         * 2 = Nominal
         */

        if (tipeDiskon == '1') {

            diskonGlobal = subtotal * nilaiDiskon / 100;

        } else if (tipeDiskon == '2') {

            diskonGlobal = nilaiDiskon;

        }

        /*
         * Diskon tidak boleh melebihi subtotal
         */

        diskonGlobal = Math.max(0, Math.min(diskonGlobal, subtotal));

        return diskonGlobal;
    }


    /* =====================================================
       8. HITUNG DPP, PPN, DP, COST RATIO DAN TOTAL
    ===================================================== */

    function hitungTotal() {

        /*
         * SUBTOTAL
         */

        let subtotal = hitungSubtotal();


        /*
         * DISKON GLOBAL
         */

        let diskonGlobal = hitungDiskonGlobal(subtotal);


        /*
         * NILAI SETELAH DISKON
         */

        let nilaiSetelahDiskon = Math.max(0, subtotal - diskonGlobal);


        /*
         * TIPE PPN
         *
         * 1 = Tanpa PPN
         * 2 = PPN 12% di luar harga
         * 3 = Harga sudah termasuk PPN 12%
         */

        let typePPN = $('#typePPN').val();

        let tarifPPN = 12 / 100;

        let dpp = 0;

        let nilaiPPN = 0;

        let totalSebelumEkspedisi = 0;


        if (typePPN == '1') {

            /*
             * Tanpa PPN
             */

            dpp = nilaiSetelahDiskon;

            nilaiPPN = 0;

            totalSebelumEkspedisi = dpp;

        } else if (typePPN == '2') {

            /*
             * PPN 12% ditambahkan ke DPP
             */

            dpp = nilaiSetelahDiskon;

            nilaiPPN = dpp * tarifPPN;

            totalSebelumEkspedisi = dpp + nilaiPPN;

        } else if (typePPN == '3') {

            /*
             * Harga sudah termasuk PPN 12%
             */

            totalSebelumEkspedisi = nilaiSetelahDiskon;

            dpp = totalSebelumEkspedisi / (1 + tarifPPN);

            nilaiPPN = totalSebelumEkspedisi - dpp;

        }


        /*
         * BIAYA EKSPEDISI
         */

        let biayaEkspedisi = hitungBiayaEkspedisi();


        /*
         * COST RATIO
         *
         * Biaya Ekspedisi / DPP x 100%
         */

        let costRatio = 0;

        if (dpp > 0) {

            costRatio = (biayaEkspedisi / dpp) * 100;

        }


        /*
         * DP
         */

        let dp = angka($('#dp').val());


        /*
         * TOTAL TAGIHAN
         */

        let totalAmount =
            totalSebelumEkspedisi +
            biayaEkspedisi -
            dp;

        if (totalAmount < 0) {

            totalAmount = 0;

        }


        /*
         * UPDATE INPUT HIDDEN / INPUT FORM
         */

        $('#subTotale').val(subtotal);

        $('#diskonGlobal').val(diskonGlobal);

        $('#totalDPP').val(dpp);

        $('#ppn').val(nilaiPPN);

        $('#biayaEkspedisi').val(biayaEkspedisi);

        $('#costRatio').val(costRatio);

        $('#totalAmount').val(totalAmount);


        /*
         * TAMPILKAN RINGKASAN
         */

        tampilkan('#subtotalText', subtotal);

        tampilkan('#diskonGlobalText', diskonGlobal);

        tampilkan('#dppText', dpp);

        tampilkan('#ppnText', nilaiPPN);

        tampilkan('#dpText', dp);

        tampilkan('#biayaEkspedisiText', biayaEkspedisi);

        $('#costRatioText').text(
            costRatio.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 4
            }) + '%'
        );

        tampilkan('#totalAmountText', totalAmount);

    }


    /* =====================================================
       9. TAMBAH BARANG
    ===================================================== */

    $(document).on('click', '.pilih-barang', function() {

        let kode = $(this).data('kode');

        let nama = $(this).data('nama');

        let satuan1 = $(this).data('satuan1');

        let satuan2 = $(this).data('satuan2');

        let konversi = angka($(this).data('konversi')) || 1;

        let berat = angka($(this).data('weight'));

        let volume = angka($(this).data('volume'));

        let hargaSatuan = angka(
            $(this).data('harga') ??
            $(this).data('hargasatuan')
        );


        /*
         * CEGAH BARANG DUPLIKAT
         */

        if ($('#invoiceTable tr[data-kode="' + kode + '"]').length) {

            alert('Barang sudah dipilih');

            return;

        }


        /*
         * TAMBAHKAN BARANG KE TABEL
         */

        $('#invoiceTable').append(`

            <tr class="item border"
                data-kode="${kode}"
                data-satuan-dasar="${satuan1}"
                data-satuan-karton="${satuan2 || ''}"
                data-konversi="${konversi}"
                data-weight="${berat}"
                data-volume="${volume}">

                <td class="p-2">

                    ${nama}

                    <input type="hidden"
                        name="produk[]"
                        value="${kode}">

                </td>


                <td class="p-2">

                    <input type="number"
                        name="qty_minta[]"
                        class="form-input w-full qty"
                        value="0"
                        min="0"
                        step="any">

                </td>


                <td class="p-2">

                    <input type="text"
                        name="deskripsi[]"
                        class="form-input w-full"
                        placeholder="Deskripsi barang">

                </td>


                <td class="p-2">

                    <select name="satuan[]"
                        class="form-input satuan">

                        <option value="${satuan1}">
                            ${satuan1}
                        </option>

                        ${
                            satuan2
                            ? `<option value="${satuan2}">${satuan2}</option>`
                            : ''
                        }

                    </select>

                </td>


                <td class="p-2">

                    <input type="number"
                        name="harga_satuan[]"
                        class="form-input w-32 harga"
                        value="${hargaSatuan}"
                        min="0"
                        step="any">

                </td>


                <td class="p-2">

                    <input type="number"
                        name="diskon[]"
                        class="form-input w-28 diskon"
                        value="0"
                        min="0"
                        step="any">

                </td>


                <td class="p-2 text-right font-semibold jumlah">

                    <span class="jumlah-text">0</span>

                    <input type="hidden"
                        name="jumlah[]"
                        value="0">

                </td>


                <td class="p-2 text-center">

                    <button type="button"
                        class="remove-detail btn bg-red-400 text-white btn-sm"
                        data-kode="${kode}">

                        Hapus

                    </button>

                </td>

            </tr>

        `);


        /*
         * HITUNG ULANG
         */

        let row = $('#invoiceTable tr[data-kode="' + kode + '"]');

        hitungRow(row);

        hitungTotal();


        /*
         * NONAKTIFKAN TOMBOL TAMBAH
         */

        $(this)
            .prop('disabled', true)
            .removeClass('bg-green-400')
            .addClass('bg-red-400 cursor-not-allowed')
            .text('Sudah dipilih');


        closeModal('modalBarang');

    });


    /* =====================================================
       10. HAPUS BARANG
    ===================================================== */

    $(document).on('click', '.remove-detail', function() {

        let kode = $(this).data('kode');

        $(this).closest('tr').remove();


        /*
         * AKTIFKAN KEMBALI TOMBOL MODAL
         */

        let btn = $('.pilih-barang[data-kode="' + kode + '"]');

        btn.prop('disabled', false)
            .removeClass('bg-red-400 cursor-not-allowed')
            .addClass('bg-green-400')
            .text('Tambahkan');


        hitungTotal();

    });


    /* =====================================================
       11. EVENT PERUBAHAN INPUT BARANG
    ===================================================== */

    $(document).on('input', '.qty, .harga, .diskon', function() {

        hitungTotal();

    });


    $(document).on('change', '.satuan', function() {

        hitungTotal();

    });


    /* =====================================================
       12. EVENT PERUBAHAN EKSPEDISI
    ===================================================== */

    $(document).on('change', '#expedisi', function() {

        hitungTotal();


        /*
         * Tampilkan nama ekspedisi terpilih
         */

        let daftarNama = [];

        $('#expedisi option:selected').each(function() {

            daftarNama.push($(this).text().trim());

        });

        $('#daftarEkspedisi').html(
            daftarNama.length
                ? daftarNama.map(nama => `<div>${nama}</div>`).join('')
                : '<span class="text-muted">Belum ada ekspedisi dipilih</span>'
        );

    });


    /* =====================================================
       13. EVENT PERUBAHAN DISKON, PPN DAN DP
    ===================================================== */

    $(document).on(
        'input change',
        '#nilaiDiskon, #typeDiskon, #typePPN, #dp',
        function() {

            hitungTotal();

        }
    );


    /* =====================================================
       14. HITUNG AWAL SAAT HALAMAN DIBUKA
    ===================================================== */

    $(document).ready(function() {

        hitungTotal();

    });

</script>






<script>
    $(document).ready(function() {
        $('#tabelBarang').DataTable({
            paging: true,        // ada pagination
            searching: true,     // aktifkan search box
            ordering: true,      // enable sorting
            info: true,          // info jumlah data
            lengthChange: false, // sembunyikan pilihan "show 10/25/50"
            pageLength: 10        // default tampil 5 baris
        });
    });
</script>

<script>
    function parseNumber(val) {
        if (!val) return 0;
        return parseFloat(val.toString().replace(/[^0-9.-]+/g, "")) || 0;
    }

    function formatRupiah(num) {
        return num.toLocaleString('id-ID');
    }

    /* ================= HITUNG SUB TOTAL ================= */
    function hitungSubTotal() {
        let subtotal = 0;

        $('input[name="jumlah[]"]').each(function () {
            subtotal += parseNumber($(this).val());
        });

        $('#subTotale').val(formatRupiah(subtotal));
        return subtotal;
    }

    /* ================= HITUNG DISKON GLOBAL ================= */
    function hitungDiskon(subtotal) {
        let typeDiskon = $('#typeDiskon').val();
        let diskon = 0;

        if (typeDiskon == 1) {
            // 🔹 Diskon persen
            let nilaiDiskon = parseNumber($('#nilaiDiskon').val());
            diskon = subtotal * (nilaiDiskon / 100);

            $('#itemDiscounts')
                .val(formatRupiah(diskon))
                .prop('readonly', true);

        } else if (typeDiskon == 2) {
            // 🔹 Diskon nominal (manual)
            diskon = parseNumber($('#itemDiscounts').val());
            $('#itemDiscounts').prop('readonly', false);
        } else {
            $('#itemDiscounts').val('').prop('readonly', true);
        }

        if (diskon < 0) diskon = 0;
        if (diskon > subtotal) diskon = subtotal;

        return diskon;
    }

    /* ================= HITUNG PPN ================= */
    function hitungPPN(subtotal, diskonGlobal) {
        let typePPN  = $('#typePPN').val();
        let tarifPPN = 12 / 100;

        let dasar = subtotal - diskonGlobal;
        if (dasar < 0) dasar = 0;

        let ppn = 0;

        if (typePPN == 2) {
            // PPN ditambah
            ppn = dasar * tarifPPN;
        } else if (typePPN == 3) {
            // PPN include (nilai minus)
            ppn = (dasar * tarifPPN) * -1;
        }

        $('#ppn').val(formatRupiah(ppn));
        return ppn;
    }

    /* ================= HITUNG TOTAL ================= */
    function hitungTotal() {
        let subtotal = hitungSubTotal();
        let diskonGlobal = hitungDiskon(subtotal);

        let uangMuka = parseNumber($('#dp').val());
        let shipping = parseNumber($('#Shipping').val());

        let ppn = hitungPPN(subtotal, diskonGlobal);
        let typePPN = $('#typePPN').val();

        let total =
            subtotal -
            diskonGlobal -
            uangMuka +
            shipping;

        // ❗ hanya PPN type 2 yang masuk total
        if (typePPN == 2) {
            total += ppn;
        }

        if (total < 0) total = 0;

        $('.cart-total').val(formatRupiah(total));
    }

    /* ================= TRIGGER ================= */

    // perubahan item
    $(document).on('input', '.qty, .harga, .diskon', function () {
        hitungTotal();
    });

    // diskon persen, dp, shipping
    $(document).on('input', '#nilaiDiskon, #dp, #Shipping', function () {
        hitungTotal();
    });

    // input manual diskon nominal
    $(document).on('input', '#itemDiscounts', function () {
        if ($('#typeDiskon').val() == 2) {
            hitungTotal();
        }
    });

    // perubahan tipe
    $(document).on('change', '#typeDiskon, #typePPN', function () {
        hitungTotal();
    });

    // hapus item
    $(document).on('click', '.remove-detail', function () {
        setTimeout(() => {
            hitungTotal();
        }, 50);
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    const selectEkspedisi = document.getElementById('expedisi');
    const daftarEkspedisi = document.getElementById('daftarEkspedisi');

    function tampilkanEkspedisi() {

        daftarEkspedisi.innerHTML = '';

        const selectedOptions = Array.from(selectEkspedisi.selectedOptions);

        if (selectedOptions.length === 0) {
            return;
        }

        selectedOptions.forEach(option => {

            const nama = option.textContent.trim();

            const item = document.createElement('div');

            item.className =
                'flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-3 py-2';

            const text = document.createElement('span');
            text.className = 'text-sm font-medium text-slate-700';
            text.textContent = nama;

            const icon = document.createElement('span');
            icon.className = 'text-xs text-green-600 font-semibold';
            icon.textContent = 'Dipilih';

            item.appendChild(text);
            item.appendChild(icon);

            daftarEkspedisi.appendChild(item);
        });
    }

    selectEkspedisi.addEventListener('change', tampilkanEkspedisi);

    tampilkanEkspedisi();
});
</script>

@endsection
@endsection
