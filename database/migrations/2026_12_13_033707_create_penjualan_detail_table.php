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
        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->id();
            $table->string('penjualan_id',10);
            $table->string('kode_produk',50);
            $table->string('nama_produk', 200);
            $table->decimal('qty', 15, 2);
            $table->string('satuan', 20);
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('diskon', 15, 2);
            $table->decimal('harga', 15, 2);

            $table->decimal('berat_kg', 18, 2);
            $table->decimal('volume_m3', 18, 2);
            $table->string('deskripsi', 200);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan_detail');
    }
};
