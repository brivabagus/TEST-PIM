
@section('script')

<script>

    /* =====================================================
       1. MODAL
    ===================================================== */

    function openModal(id) {
        $('#' + id).removeClass('hidden').addClass('flex');
    }

    function closeModal(id) {
        $('#' + id).addClass('hidden').removeClass('flex');
    }

    $(document).on('click', '[data-modal-close]', function() {
        closeModal($(this).data('modal-close'));
    });


    /* =====================================================
       2. HELPER ANGKA
    ===================================================== */

    function angka(nilai) {

        if (nilai === null || nilai === undefined || nilai === '') {
            return 0;
        }

        // Input number menggunakan titik sebagai desimal.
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


    /* =====================================================
       3. HITUNG JUMLAH BARANG PER BARIS
    ===================================================== */

    function hitungRow(row) {

        let qty = angka(row.find('.qty').val());

        let harga = angka(row.find('.harga').val());

        let diskon = angka(row.find('.diskon').val());

        let jumlah = Math.max(0, (qty * harga) - diskon);

        row.find('.jumlah-text').text(formatAngka(jumlah));

        row.find('input[name="jumlah[]"]').val(jumlah);

        return jumlah;

    }


    /* =====================================================
       4. HITUNG SUBTOTAL
    ===================================================== */

    function hitungSubtotal() {

        let subtotal = 0;

        $('#invoiceTable tr.item').each(function() {

            subtotal += hitungRow($(this));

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

            let satuan = String(row.find('.satuan').val() || '');

            let satuanDasar = String(row.attr('data-satuan-dasar') || '');

            let satuanKarton = String(row.attr('data-satuan-karton') || '');

            let konversi = angka(row.attr('data-konversi')) || 1;

            let beratPerKarton = angka(row.attr('data-weight'));

            let volumePerKarton = angka(row.attr('data-volume'));

            let jumlahKarton = 0;

            /*
             * Jika satuan yang dipilih adalah karton:
             * jumlah karton = qty.
             *
             * Jika satuan yang dipilih adalah satuan dasar:
             * jumlah karton = qty / konversi.
             */

            if (satuan === satuanKarton && satuanKarton !== '') {

                jumlahKarton = qty;

            } else if (satuan === satuanDasar) {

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

            /*
             * Jika tarif KG dan M3 tersedia:
             * gunakan biaya yang lebih besar.
             */

            if (biayaKg !== null && biayaM3 !== null) {

                biayaDipakai = Math.max(biayaKg, biayaM3);

            } else if (biayaKg !== null) {

                biayaDipakai = biayaKg;

            } else if (biayaM3 !== null) {

                biayaDipakai = biayaM3;

            }

            totalBiaya += biayaDipakai;

        });


        /*
         * SIMPAN NILAI MENTAH
         */

        $('#totalBerat').val(data.totalBerat);

        $('#totalKubikasi').val(data.totalKubikasi);

        $('#biayaEkspedisi').val(totalBiaya);


        /*
         * TAMPILKAN BERAT DAN KUBIKASI
         */

        $('#totalBeratText').text(formatAngka(data.totalBerat));

        $('#totalKubikasiText').text(formatAngka(data.totalKubikasi));


        /*
         * TAMPILKAN TOTAL EKSPEDISI
         */

        $('#biayaEkspedisiText').text(formatAngka(totalBiaya));

        $('#shippingDisplay').val(formatAngka(totalBiaya));


        return totalBiaya;

    }


    /* =====================================================
       7. HITUNG DISKON GLOBAL
    ===================================================== */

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


    /* =====================================================
       8. HITUNG TOTAL TRANSAKSI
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

        let dasar = Math.max(0, subtotal - diskonGlobal);


        /*
         * PPN
         *
         * 1 = Tanpa PPN
         * 2 = PPN ditambahkan 12%
         * 3 = Harga sudah termasuk PPN 12%
         */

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

        $('#ppn').val(formatAngka(ppn));

        $('#costRatioDisplay').val(formatPersen(costRatio));

        $('#totalAmount').val(formatAngka(total));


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


    /* =====================================================
       9. TAMBAH BARANG
    ===================================================== */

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


    /* =====================================================
       10. HAPUS BARANG
    ===================================================== */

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


    /* =====================================================
       11. EVENT INPUT BARANG
    ===================================================== */

    $(document).on('input', '.qty, .harga, .diskon', function() {

        hitungTotal();

    });

    $(document).on('change', '.satuan', function() {

        hitungTotal();

    });


    /* =====================================================
       12. EVENT EKSPEDISI
    ===================================================== */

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


    /* =====================================================
       13. EVENT DISKON, PPN DAN DP
    ===================================================== */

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


    /* =====================================================
       14. SYARAT PEMBAYARAN DAN TANGGAL TEMPO
    ===================================================== */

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


    /* =====================================================
       15. DATATABLE DAN HITUNG AWAL
    ===================================================== */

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
