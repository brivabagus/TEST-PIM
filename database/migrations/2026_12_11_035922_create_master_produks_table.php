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
        Schema::create('master_produk', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->text('deskripsi');
            $table->string('satuan', 20);
            $table->string('satuan_kubikasi', 20);
            $table->decimal('weight_kg_karton', 12, 2);
            $table->decimal('volume_m3_karton', 12, 3);
            $table->decimal('konversi', 12, 2);
            $table->decimal('harga_satuan', 15, 2);
            $table->tinyInteger('status',1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_produk');
    }
};
