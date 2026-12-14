
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_pesanan_ekspedisi', function (Blueprint $table) {

            // Hapus foreign key lama
            $table->dropForeign(
                'surat_pesanan_ekspedisi_surat_pesanan_id_foreign'
            );

            // Buat foreign key baru ke tabel penjualan
            $table->foreign('surat_pesanan_id')
                ->references('id')
                ->on('penjualan')
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::table('surat_pesanan_ekspedisi', function (Blueprint $table) {

            // Hapus foreign key ke penjualan
            $table->dropForeign(
                'surat_pesanan_ekspedisi_surat_pesanan_id_foreign'
            );

            // Kembalikan foreign key ke surat_pesanan
            $table->foreign('surat_pesanan_id')
                ->references('id')
                ->on('surat_pesanan')
                ->onDelete('cascade');

        });
    }
};
