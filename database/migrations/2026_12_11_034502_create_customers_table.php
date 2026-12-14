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
        Schema::create('customer', function (Blueprint $table) {
            $table->id();
            $table->string('kode',10);
            $table->string('gelar',10);
            $table->string('nama_customer', 150);
            $table->string('identitas', 20);
            $table->string('identitasNumber', 100);
            $table->string('nama_perusahaan', 200)->nullable();
            $table->text('alamat')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('npwp', 50)->nullable();
            $table->tinyInteger('status',1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
