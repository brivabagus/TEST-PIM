<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sp', 40)->unique();
            $table->date('tanggal');
            $table->foreignId('customer_id')->constrained('customer')->restrictOnDelete();
            $table->decimal('total_dpp', 18, 2)->default(0);
            $table->decimal('total_berat_kg', 18, 2)->default(0);
            $table->decimal('total_volume_m3', 18, 2)->default(0);
            $table->decimal('total_biaya_ekspedisi', 18, 2)->default(0);
            $table->decimal('cost_ratio', 10, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('surat_pesanan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_pesanan_id')->constrained('surat_pesanan')->cascadeOnDelete();
            $table->foreignId('master_produk_id')->constrained('master_produk')->restrictOnDelete();
            $table->string('kode_produk', 50);
            $table->text('deskripsi_produk');
            $table->string('satuan', 20);
            $table->decimal('qty', 18, 2);
            $table->decimal('harga_satuan', 18, 2);
            $table->decimal('dpp', 18, 2);
            $table->decimal('jumlah_karton', 18, 2);
            $table->decimal('berat_kg', 18, 2);
            $table->decimal('volume_m3', 18, 2);
            $table->timestamps();
        });

        Schema::create('surat_pesanan_ekspedisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_pesanan_id')->constrained('surat_pesanan')->cascadeOnDelete();
            $table->foreignId('master_ekspedisi_id')->constrained('master_ekspedisi')->restrictOnDelete();
            $table->string('nama_ekspedisi', 150);
            $table->decimal('tarif_kg', 15, 2)->nullable();
            $table->decimal('tarif_m3', 15, 2)->nullable();
            $table->decimal('biaya_berdasarkan_kg', 18, 2)->nullable();
            $table->decimal('biaya_berdasarkan_m3', 18, 2)->nullable();
            $table->decimal('biaya_dipakai', 18, 2);
            $table->string('dasar_perhitungan', 5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_pesanan');
        Schema::dropIfExists('surat_pesanan_ekspedisi');
        Schema::dropIfExists('surat_pesanan_detail');
    }
};
