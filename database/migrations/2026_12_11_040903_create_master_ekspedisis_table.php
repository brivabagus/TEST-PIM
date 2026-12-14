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
        Schema::create('master_ekspedisi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ekspedisi', 150)->unique();
            $table->decimal('tarif_kg', 15, 2)->nullable();
            $table->decimal('tarif_m3', 15, 2)->nullable();
            $table->tinyInteger('status', 1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_ekspedisi');
    }
};
