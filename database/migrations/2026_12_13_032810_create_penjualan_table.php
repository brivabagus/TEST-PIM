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
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('kode',10)->unique();
            $table->string('no_penjualan', 50);
            $table->foreignId('customer_id')->constrained('customer')->restrictOnDelete();
            $table->date('tanggal');
            $table->date('tanggal_tempo');
            $table->tinyInteger('id_pembayaran');
            $table->text('keterangan')->nullable();
            $table->tinyInteger('typeDiskon', 1);
            $table->decimal('nilaiDiskon', 18, 2);

            $table->decimal('diskon_global', 18, 2);
            $table->decimal('total_dpp', 18, 2);

            $table->decimal('total_harga', 18, 2)->default(0);
            $table->integer('persen')->default(0);
            $table->decimal('nilai_ppn', 18, 2)->default(0);
            $table->decimal('dp', 18, 2)->default(0);
            $table->decimal('sisa_tagihan', 18, 2)->default(0);

            $table->decimal('total_berat_kg', 18, 2);
            $table->decimal('total_volume_m3', 18, 2);
            $table->decimal('total_biaya_ekspedisi', 18, 2);
            $table->decimal('cost_ratio', 10, 2);

            $table->tinyInteger('status')->default(0);;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
