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
                <li class="text-slate-700">Create {{ $judul }}</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 gap-5 mb-5 xl:grid-cols-12">
            <div class="xl:col-span-2">
                <h5 class="text-16">Create {{ $judul }}</h5>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('penjualan/save') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                        <div class="xl:col-span-4">
                            <label class="inline-block mb-2 text-base font-medium">
                                ID Penjualan
                            </label>

                            <input type="text" name="no_penjualan" id="no_penjualan" class="form-input w-full" value="{{ $noPenjualan }}" readonly>
                            <input type="hidden" name="kode" id="kode" value="{{ $kd }}">
                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Customer
                            </label>

                            <select class="form-input w-full" data-choices name="customer" id="customer" required>
                                <option value="">Pilih Customer</option>
                                @foreach($cst as $ak)
                                    <option value="{{ $ak->id }}">
                                        {{ $ak->nama_customer }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="xl:col-span-4">
                            <label class="inline-block mb-2 text-base font-medium">
                                Ekspedisi (Bisa lebih dari satu)
                            </label>

                            <select id="expedisi" name="expedisi[]" multiple data-choices>
                                @foreach ($expedisi as $ak)
                                    <option
                                        value="{{ $ak->id }}"
                                        data-tarif-kg="{{ $ak->tarif_kg ?? 0 }}"
                                        data-tarif-m3="{{ $ak->tarif_m3 ?? 0 }}">
                                        {{ $ak->nama_ekspedisi }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-slate-500">
                                Pilih satu atau beberapa ekspedisi untuk pengiriman/transit.
                            </small>

                            <div id="daftarEkspedisi" class="mt-3 space-y-2"></div>
                        </div>
                        <div class="xl:col-span-12">
                            <label class="inline-block mb-2 text-base font-medium">
                                Pesan
                            </label>
                            <textarea class="form-input w-full" name="pesan" id="pesan" rows="3" placeholder="Contoh: Pembayaran 50% sebelum kirim"></textarea>
                        </div>
                        <div class="xl:col-span-4">
                            <label class="inline-block mb-2 text-base font-medium">
                                Syarat Pembayaran
                            </label>

                            <select class="form-input w-full" data-choices name="syrtbyr_id" id="syrtbyr_id" required>
                                <option value="">Pilih Syarat Bayar</option>
                                @foreach($syrt as $ak)
                                    <option value="{{ $ak->id }}:{{ $ak->durasi }}">
                                        {{ $ak->nama_bayar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Tgl. Transaksi
                            </label>
                            <input type="text" id="tgl_permintaan" name="tgl_permintaan" class="form-input w-full" data-provider="flatpickr" value="{{ now()->format('Y-m-d') }}" readonly>
                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                Tgl. Due Date
                            </label>
                            <input type="text" id="tgl_tempo" name="tgl_tempo" class="form-input w-full" data-provider="flatpickr" readonly>
                        </div>

                        <div class="xl:col-span-4">
                            <label class="inline-block mb-2 text-base font-medium">
                                Type Diskon
                            </label>

                            <select class="form-input w-full" data-choices name="typeDiskon" id="typeDiskon">
                                <option value="">Pilih Tipe Diskon</option>
                                <option value="1">Persen (%)</option>
                                <option value="2">Nominal (Rp)</option>
                            </select>
                        </div>

                        <div class="xl:col-span-3 hidden" id="wrapNilaiDiskon">
                            <label class="inline-block mb-2 text-base font-medium">
                                Nilai Diskon
                            </label>
                            <input type="number" name="nilaiDiskon" id="nilaiDiskon" class="form-input w-full" value="0" min="0" step="any">
                        </div>

                        <div class="xl:col-span-3">
                            <label class="inline-block mb-2 text-base font-medium">
                                PPN 12%
                            </label>

                            <select class="form-input w-full" data-choices name="typePPN" id="typePPN">
                                <option value="">Pilih Tipe PPN</option>
                                <option value="1">Tidak</option>
                                <option value="2">Ya</option>
                                <option value="3">Include</option>
                            </select>
                        </div>

                    </div>

                    <div class="my-5">
                        <button type="button"
                            onclick="openModal('modalBarang')"
                            class="px-3 py-2 text-black bg-green-300 rounded hover:bg-sky-300">
                            + Tambah Barang
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full whitespace-nowrap">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2 border">Nama Barang</th>
                                    <th class="px-3 py-2 border">Jumlah</th>
                                    <th class="px-3 py-2 border">Deskripsi</th>
                                    <th class="px-3 py-2 border">Satuan</th>
                                    <th class="px-3 py-2 border">Harga</th>
                                    <th class="px-3 py-2 border">Diskon (Rp)</th>
                                    <th class="px-3 py-2 border">Berat (Kg)</th>
                                    <th class="px-3 py-2 border">Kubikasi (M3)</th>
                                    <th class="px-3 py-2 border">Jumlah</th>
                                    <th class="px-3 py-2 border">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="invoiceTable">
                                {{-- Barang ditambahkan melalui JavaScript --}}
                            </tbody>

                            <tbody>
                                <tr class="summary-spacing">
                                    <td colspan="6"></td>
                                </tr>
                            </tbody>

                            {{-- RINGKASAN --}}
                            <tbody id="summaryRows">
                                <tr>
                                    <td colspan="5"></td>
                                    <td class="border px-3 py-2">Subtotal</td>
                                    <td class="border px-3 py-2">
                                        <input type="text" id="subTotale" name="subTotale" class="form-input w-full border-none" value="0" readonly>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="5"></td>
                                    <td class="border px-3 py-2">Diskon Global</td>
                                    <td class="border px-3 py-2">
                                        <input type="text" id="diskonGlobalDisplay" class="form-input w-full border-none" value="0" readonly>
                                        <input type="hidden" name="diskon_global" id="diskonGlobal" value="0">
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="5"></td>
                                    <td class="border px-3 py-2">DPP</td>
                                    <td class="border px-3 py-2">
                                        <input type="text" id="totalDppDisplay" class="form-input w-full border-none" value="0" readonly>
                                        <input type="hidden" name="total_dpp" id="totalDPP" value="0">
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="5"></td>
                                    <td class="border px-3 py-2">PPN</td>
                                    <td class="border px-3 py-2">
                                        <input type="text" name="ppn" id="ppn" class="form-input w-full border-none" value="0" readonly>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="5"></td>
                                    <td class="border px-3 py-2">Uang Muka</td>
                                    <td class="border px-3 py-2">
                                        <input type="number" name="dp" id="dp" class="form-input w-full" value="0" min="0" step="any">
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="5"></td>

                                </tr>

                                <tr>
                                    <td colspan="5"></td>

                                </tr>

                                <tr>
                                    <td colspan="5"></td>
                                    <td class="border px-3 py-2 font-semibold">
                                        Total Tagihan
                                    </td>
                                    <td class="border px-3 py-2">
                                        <input type="text" name="totalAmount" id="totalAmount" class="form-input w-full border-none font-semibold" value="0" readonly>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="grid grid-cols-1 gap-3 mt-5 md:grid-cols-3">
                        <div class="p-3 border rounded">
                            <div class="text-sm text-slate-500">Total Berat</div>
                            <strong>
                                <span id="totalBeratText">0</span> KG
                            </strong>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="text-sm text-slate-500">Total Kubikasi</div>
                            <strong>
                                <span id="totalKubikasiText">0</span> M3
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
                        <button type="submit"
                            class="text-white btn bg-custom-500">
                            <i data-lucide="save" class="inline-block mr-1 size-4"></i>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div id="modalBarang" class="fixed inset-0 z-drawer hidden items-center justify-center bg-black/50 p-3">
    <div class="w-full max-w-5xl bg-white shadow rounded-md dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b">
            <h5 class="text-16">Pilih Barang</h5>
            <button type="button"
                data-modal-close="modalBarang"
                class="text-slate-400 hover:text-red-500">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="max-h-[70vh] p-4 overflow-y-auto">
            <table class="table table-bordered w-full" id="tabelBarang">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="p-2">No</th>
                        <th class="p-2">Nama Barang</th>
                        <th class="p-2">Konversi</th>
                        <th class="p-2">Berat / Karton</th>
                        <th class="p-2">Volume / Karton</th>
                        <th class="p-2">Harga</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prod as $i => $produk)
                        <tr class="border-b">
                            <td class="p-2">{{ $i + 1 }}</td>
                            <td class="p-2">
                                {{ $produk->deskripsi }}
                            </td>
                            <td class="p-2">
                                {{ $produk->konversi }}
                                {{ $produk->satuan }}
                                /
                                {{ $produk->satuan_kubikasi }}
                            </td>
                            <td class="p-2">
                                {{ $produk->weight_kg_karton }}
                            </td>
                            <td class="p-2">
                                {{ $produk->volume_m3_karton }}
                            </td>
                            <td class="p-2">
                                {{ number_format($produk->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="p-2">
                                <button type="button"
                                    class="btn btn-sm bg-green-400 text-white pilih-barang"

                                    data-kode="{{ $produk->kode }}"
                                    data-nama="{{ $produk->deskripsi }}"

                                    data-satuan-dasar="{{ $produk->satuan }}"
                                    data-satuan-karton="{{ $produk->satuan_kubikasi }}"

                                    data-konversi="{{ $produk->konversi }}"

                                    data-harga-dasar="{{ $produk->harga_satuan }}"

                                    data-weight="{{ $produk->weight_kg_karton }}"
                                    data-volume="{{ $produk->volume_m3_karton }}">

                                    Tambahkan

                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('script')

@section('script')

<script>

    //    1. MODAL

    function openModal(id) {
        $('#' + id).removeClass('hidden').addClass('flex');
    }

    function closeModal(id) {
        $('#' + id).addClass('hidden').removeClass('flex');
    }

    $(document).on('click', '[data-modal-close]', function() {
        closeModal($(this).data('modal-close'));
    });


    //    2. HELPER ANGKA

    function angka(nilai) {
        if (nilai === null || nilai === undefined || nilai === '') {
            return 0;
        }
        let hasil = parseFloat(nilai);
        return Number.isFinite(hasil) ? hasil : 0;
    }

    function formatAngka(nilai) {
        return angka(nilai).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function formatPersen(nilai) {
        return angka(nilai).toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 4
        }) + '%';
    }


    //    3. HITUNG JUMLAH BARANG PER BARIS

    function hitungRow(row) {
        let qty = angka(row.find('.qty').val());
        let harga = angka(row.find('.harga').val());
        let diskon = angka(row.find('.diskon').val());
        let jumlah = Math.max(0, (qty * harga) - diskon);
        row.find('.jumlah-text').text(formatAngka(jumlah));
        row.find('input[name="jumlah[]"]').val(jumlah);
        return jumlah;
    }


    //    4. HITUNG SUBTOTAL

    function hitungSubtotal() {
        let subtotal = 0;
        $('#invoiceTable tr.item').each(function() {
            subtotal += hitungRow($(this));
        });

        return subtotal;

    }

    //    5. HITUNG BERAT DAN KUBIKASI

    function hitungBeratKubikasi() {

        let totalBerat = 0;
        let totalKubikasi = 0;

        $('#invoiceTable tr.item').each(function () {

            let row = $(this);

            let qty = angka(row.find('.qty').val());

            let satuan = String(row.find('.satuan').val() || '');

            let satuanDasar = String(row.attr('data-satuan-dasar') || '');
            let satuanKarton = String(row.attr('data-satuan-karton') || '');

            let konversi = angka(row.attr('data-konversi'));

            let berat = angka(row.attr('data-weight'));
            let volume = angka(row.attr('data-volume'));

            // Hitung jumlah karton
            let qtyKarton = 0;

            if (satuan === satuanKarton && satuanKarton !== '') {

                qtyKarton = qty;

            } else if (satuan === satuanDasar) {

                qtyKarton = konversi > 0 ? qty / konversi : 0;

            }

            // Hitung berat dan volume
            let beratRow = qtyKarton * berat;
            let volumeRow = qtyKarton * volume;

            // Tampilkan berat
            row.find('.berat-text').text(
                beratRow.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })
            );

            // Tampilkan kubikasi
            row.find('.kubikasi-text').text(
                volumeRow.toLocaleString('id-ID', {
                    minimumFractionDigits: 4,
                    maximumFractionDigits: 4
                })
            );

            // Simpan ke hidden input
            row.find('.berat-input').val(beratRow.toFixed(4));

            row.find('.volume-input').val(volumeRow.toFixed(6));

            // Akumulasi total
            totalBerat += beratRow;
            totalKubikasi += volumeRow;

            // Debug per produk
            console.log('PERHITUNGAN BARANG:', {
                nama: row.find('td:first').text().trim(),
                qty: qty,
                satuan: satuan,
                konversi: konversi,
                beratPerKarton: berat,
                volumePerKarton: volume,
                qtyKarton: qtyKarton,
                beratRow: beratRow,
                volumeRow: volumeRow,
                inputBerat: row.find('.berat-input').val(),
                inputVolume: row.find('.volume-input').val()
            });

        });

        // Simpan total
        $('#totalBerat').val(totalBerat.toFixed(4));
        $('#totalKubikasi').val(totalKubikasi.toFixed(6));

        return {
            totalBerat: totalBerat,
            totalKubikasi: totalKubikasi
        };
    }

    // 6. HITUNG BIAYA EKSPEDISI

    function hitungBiayaEkspedisi() {
        let data = hitungBeratKubikasi();
        let totalBiaya = 0;

        $('#expedisi option:selected').each(function() {
            let tarifKg = angka($(this).attr('data-tarif-kg'));
            let tarifM3 = angka($(this).attr('data-tarif-m3'));
            let biayaKg = tarifKg > 0
                ? data.totalBerat * tarifKg
                : null;

            let biayaM3 = tarifM3 > 0
                ? data.totalKubikasi * tarifM3
                : null;

            let biayaDipakai = 0;


            //   Jika tarif KG dan M3 tersedia:
            //   gunakan biaya yang lebih besar.

            if (biayaKg !== null && biayaM3 !== null) {

                biayaDipakai = Math.max(biayaKg, biayaM3);

            } else if (biayaKg !== null) {

                biayaDipakai = biayaKg;

            } else if (biayaM3 !== null) {

                biayaDipakai = biayaM3;

            }

            totalBiaya += biayaDipakai;

        });


        // SIMPAN NILAI MENTAH


        $('#totalBerat').val(data.totalBerat);
        $('#totalKubikasi').val(data.totalKubikasi);
        $('#biayaEkspedisi').val(totalBiaya);

        // TAMPILKAN BERAT DAN KUBIKASI

        $('#totalBeratText').text(formatAngka(data.totalBerat));
        $('#totalKubikasiText').text(formatAngka(data.totalKubikasi));


        // TAMPILKAN TOTAL EKSPEDISI

        $('#biayaEkspedisiText').text(formatAngka(totalBiaya));
        $('#shippingDisplay').val(formatAngka(totalBiaya));

        console.log({
            berat: data.totalBerat,
            kubikasi: data.totalKubikasi,
            ekspedisiDipilih: $('#expedisi option:selected').length,
            tarifKg: $('#expedisi option:selected').first().attr('data-tarif-kg'),
            tarifM3: $('#expedisi option:selected').first().attr('data-tarif-m3'),
            totalBiaya: totalBiaya
        });


        return totalBiaya;

    }


    //    7. HITUNG DISKON GLOBAL

    function hitungDiskonGlobal(subtotal) {

        let tipeDiskon = $('#typeDiskon').val();

        let nilaiDiskon = angka($('#nilaiDiskon').val());

        let diskon = 0;

        if (tipeDiskon === '1') {

            // Diskon berdasarkan persentase.
            diskon = subtotal * nilaiDiskon / 100;

        } else if (tipeDiskon === '2') {

            // Diskon berdasarkan nominal.
            diskon = nilaiDiskon;

        }

        return Math.max(0, Math.min(diskon, subtotal));

    }


    //    8. HITUNG TOTAL TRANSAKSI

    function hitungTotal() {

        // SUBTOTAL

        let subtotal = hitungSubtotal();



        // DISKON GLOBAL


        let diskonGlobal = hitungDiskonGlobal(subtotal);

        let dasar = Math.max(0, subtotal - diskonGlobal);


        // PPN
        //  1 = Tanpa PPN
        //  2 = PPN ditambahkan 12%
        //  3 = Harga sudah termasuk PPN 12%


        let typePPN = $('#typePPN').val();

        let tarifPPN = 0.12;

        let dpp = 0;

        let ppn = 0;

        let totalSebelumEkspedisi = 0;

        if (typePPN === '1') {

            dpp = dasar;

            ppn = 0;

            totalSebelumEkspedisi = dpp;

        } else if (typePPN === '2') {

            dpp = dasar;

            ppn = dpp * tarifPPN;

            totalSebelumEkspedisi = dpp + ppn;

        } else if (typePPN === '3') {

            totalSebelumEkspedisi = dasar;

            dpp = dasar / (1 + tarifPPN);

            ppn = dasar - dpp;

        } else {

            dpp = dasar;

            ppn = 0;

            totalSebelumEkspedisi = dasar;

        }


        /*
         * BIAYA EKSPEDISI
         */

        let biayaEkspedisi = hitungBiayaEkspedisi();


        /*
         * COST RATIO
         *
         * Biaya ekspedisi / DPP x 100%
         */

        let costRatio = 0;

        if (dpp > 0) {

            costRatio = (biayaEkspedisi / dpp) * 100;

        }


        /*
         * UANG MUKA
         */

        let dp = angka($('#dp').val());


        /*
         * TOTAL TAGIHAN
         */

        let total = totalSebelumEkspedisi + biayaEkspedisi - dp;

        total = Math.max(0, total);

        //angka 2 digit belakang koma
        dpp = Number(dpp.toFixed(2));
        ppn = Number(ppn.toFixed(2));
        total = Number(total.toFixed(2));


        /*
         * SIMPAN NILAI MENTAH
         *
         * Jangan menggunakan formatAngka pada input
         * yang akan dikirim ke controller.
         */

        $('#diskonGlobal').val(diskonGlobal);

        $('#totalDPP').val(dpp);

        $('#costRatio').val(costRatio);


        /*
         * TAMPILKAN NILAI
         */

        $('#subTotale').val(formatAngka(subtotal));

        $('#diskonGlobalDisplay').val(formatAngka(diskonGlobal));

        $('#totalDppDisplay').val(formatAngka(dpp));

        $('#ppn').val(ppn.toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }));

        $('#costRatioDisplay').val(formatPersen(costRatio));

        $('#totalAmount').val(total.toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }));

        /*
         * DEBUG CONSOLE
         */

        console.log('PERHITUNGAN PENJUALAN', {
            subtotal: subtotal,
            diskonGlobal: diskonGlobal,
            dpp: dpp,
            ppn: ppn,
            totalBerat: angka($('#totalBerat').val()),
            totalKubikasi: angka($('#totalKubikasi').val()),
            biayaEkspedisi: biayaEkspedisi,
            costRatio: costRatio,
            dp: dp,
            total: total
        });

    }


    // /  9. TAMBAH BARANG

    $(document).on('click', '.pilih-barang', function() {

        let tombol = $(this);
        let kode = tombol.attr('data-kode');
        let nama = tombol.attr('data-nama');
        let satuan1 = tombol.attr('data-satuan-dasar') || '';
        let satuan2 = tombol.attr('data-satuan-karton') || '';
        let konversi = angka(tombol.attr('data-konversi')) || 1;
        let hargaSatuan = angka(tombol.attr('data-harga-dasar'));
        let berat = angka(tombol.attr('data-weight'));
        let volume = angka(tombol.attr('data-volume'));

        /*
         * CEGAH BARANG DUPLIKAT
         */

        if ($('#invoiceTable tr[data-kode="' + kode + '"]').length > 0) {

            alert('Barang sudah dipilih');

            return;

        }


        /*
         * PILIHAN SATUAN
         */

        let pilihanSatuan = `
            <option value="${satuan1}">${satuan1}</option>
        `;

        if (satuan2 && satuan2 !== satuan1) {

            pilihanSatuan += `
                <option value="${satuan2}">${satuan2}</option>
            `;

        }


        /*
         * BARIS BARANG
         */

        let html = `

            <tr class="item border"
                data-kode="${kode}"
                data-satuan-dasar="${satuan1}"
                data-satuan-karton="${satuan2}"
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
                        ${pilihanSatuan}
                    </select>
                </td>

                <td class="p-2">
                    <input type="number"
                        name="harga_satuan[]"
                        class="form-input w-32 harga"
                        data-harga-dasar="${hargaSatuan}"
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

                {{-- BERAT --}}
                 <td class="p-2 text-right">
                    <span class="berat-text">0,00</span>
                    <input type="hidden"
                        name="berat_kg[]"
                        class="berat-input"
                        value="0">
                </td>

                {{-- KUBIKASI --}}
                <td class="p-2 text-right">
                    <span class="kubikasi-text">0,0000</span>
                    <input type="hidden"
                        name="volume_m3[]"
                        class="volume-input"
                        value="0">
                </td>

                {{-- JUMLAH HARGA --}}
                <td class="p-2 text-right font-semibold">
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

        `;

        $('#invoiceTable').append(html);


        /*
         * NONAKTIFKAN TOMBOL
         */

        tombol
            .prop('disabled', true)
            .removeClass('bg-green-400')
            .addClass('bg-red-400 cursor-not-allowed')
            .text('Sudah dipilih');


        /*
         * HITUNG ULANG
         */

        hitungTotal();

        closeModal('modalBarang');

    });


    //    10. HAPUS BARANG

    $(document).on('click', '.remove-detail', function() {

        let kode = $(this).attr('data-kode');

        $(this).closest('tr').remove();

        let tombol = $('.pilih-barang[data-kode="' + kode + '"]');

        tombol
            .prop('disabled', false)
            .removeClass('bg-red-400 cursor-not-allowed')
            .addClass('bg-green-400')
            .text('Tambahkan');

        hitungTotal();

    });


//    11. EVENT INPUT BARANG DAN PERUBAHAN SATUAN

    // Perubahan jumlah, harga manual, dan diskon
    $(document).on('input', '.qty, .harga, .diskon', function() {

        // Jika user mengubah harga secara manual,
        // jadikan harga tersebut sebagai harga dasar baru.
        if ($(this).hasClass('harga')) {

            let row = $(this).closest('tr');

            let satuan = String(row.find('.satuan').val() || '');

            let satuanDasar = String(row.attr('data-satuan-dasar') || '');

            let satuanKarton = String(row.attr('data-satuan-karton') || '');

            let konversi = angka(row.attr('data-konversi')) || 1;

            let hargaInput = $(this);

            let hargaSekarang = angka(hargaInput.val());

            let hargaDasar = hargaSekarang;

            // Jika sedang menggunakan satuan karton,
            // konversikan kembali menjadi harga satuan dasar.
            if (satuan === satuanKarton && satuanKarton !== '') {

                hargaDasar = hargaSekarang / konversi;

            }

            hargaInput.attr('data-harga-dasar', hargaDasar);

        }

        hitungTotal();

    });


    // Perubahan satuan
    $(document).on('change', '.satuan', function() {

    let row = $(this).closest('tr');

    let satuanDipilih = String($(this).val() || '');

    let satuanDasar = String(row.attr('data-satuan-dasar') || '');

    let satuanKarton = String(row.attr('data-satuan-karton') || '');

    let hargaInput = row.find('.harga');

    let hargaDasar = angka(hargaInput.attr('data-harga-dasar'));

    let konversi = angka(row.attr('data-konversi')) || 1;

    let hargaBaru = hargaDasar;

    if (satuanDipilih === satuanKarton && satuanKarton !== '') {

        hargaBaru = hargaDasar * konversi;

    } else if (satuanDipilih === satuanDasar) {

        hargaBaru = hargaDasar;

    }

    hargaInput.val(hargaBaru);

    hitungTotal();

});

    //    12. EVENT EKSPEDISI

    $(document).on('change', '#expedisi', function() {

        let daftarNama = [];

        $('#expedisi option:selected').each(function() {

            daftarNama.push($(this).text().trim());

        });

        $('#daftarEkspedisi').empty();

        daftarNama.forEach(function(nama) {

            $('#daftarEkspedisi').append(`
                <div class="flex items-center justify-between rounded-md border px-3 py-2">
                    <span>${nama}</span>
                    <span class="text-green-600 text-xs">Dipilih</span>
                </div>
            `);

        });

        hitungTotal();

    });


    //    13. EVENT DISKON, PPN DAN DP

    $(document).on(
        'input change',
        '#nilaiDiskon, #typeDiskon, #typePPN, #dp',
        function() {

            if ($(this).attr('id') === 'typeDiskon') {

                let tipe = $(this).val();

                if (tipe === '1' || tipe === '2') {

                    $('#wrapNilaiDiskon').removeClass('hidden');

                } else {

                    $('#wrapNilaiDiskon').addClass('hidden');

                    $('#nilaiDiskon').val(0);

                }

            }

            hitungTotal();

        }
    );


    //    14. SYARAT PEMBAYARAN DAN TANGGAL TEMPO

    function handleSyaratBayar() {

        let paymentDuration = $('#syrtbyr_id').val();

        if (!paymentDuration || !paymentDuration.includes(':')) {
            return;
        }

        let bagian = paymentDuration.split(':');

        let id = parseInt(bagian[0]);

        let duration = parseInt(bagian[1]);

        let tanggal = $('#tgl_permintaan').val();

        if (!tanggal || isNaN(duration)) {
            return;
        }

        if (id === 5) {

            $('#tgl_tempo').prop('readonly', false);

        } else {

            $('#tgl_tempo').prop('readonly', true);

            let selectedDate = new Date(tanggal + 'T00:00:00');

            selectedDate.setDate(selectedDate.getDate() + duration);

            let tahun = selectedDate.getFullYear();

            let bulan = String(selectedDate.getMonth() + 1).padStart(2, '0');

            let hari = String(selectedDate.getDate()).padStart(2, '0');

            $('#tgl_tempo').val(`${tahun}-${bulan}-${hari}`);

        }

    }

    $(document).on('change', '#syrtbyr_id, #tgl_permintaan', function() {

        handleSyaratBayar();

    });


    //    15. DATATABLE DAN HITUNG AWAL

    $(document).ready(function() {

        if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#tabelBarang')) {

            $('#tabelBarang').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                lengthChange: false,
                pageLength: 10
            });

        }

        handleSyaratBayar();

        hitungTotal();

    });

</script>

@endsection
@endsection
