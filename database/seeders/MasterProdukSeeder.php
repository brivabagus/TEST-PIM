<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\MasterProduk;
use Illuminate\Database\Seeder;

class MasterProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['J1.2.ALK.03', 'ALKOHOL 70% @1000 ML', 'BTL', 'KRT', 15.11, 0.037, 15, 1200, 1],
            ['J4.2.PCT.02', 'PARACETAMOL SIRUP OGB @60 ML - 48 BTL', 'BTL', 'KRT', 4.59, 0.012, 48, 1500, 1],
            ['J4.2.PCD.02', 'PIMTRAKOL RASA CHERRY @60 ML - 48 BTL', 'BTL', 'KRT', 6.41, 0.018, 50, 1600, 1],
            ['J4.2.PLD.02', 'PIMTRAKOL RASA LEMON @60 ML - 48 BTL', 'BTL', 'KRT', 6.41, 0.018, 50, 1600, 1],
            ['J5.6.PCT.01', 'PARACETAMOL 500 MG 10 STRIP @10 KAP', 'DOS', 'KRT', 7.36, 0.063, 64, 800, 1],
            ['J1.2.ALK.01', 'ALKOHOL 70% @100 ML', 'BTL', 'KRT', 10.37, 0.022, 96, 150, 1],
            ['J4.2.PPA.02', 'PIMACOLIN PLUS RASA APEL @60 ML', 'BTL', 'KRT', 8.56, 0.023, 96, 1550, 1],
            ['J4.2.PMM.02', 'PIMACOLIN RASA MILK @60 ML', 'BTL', 'KRT', 8.56, 0.023, 96, 1550, 1],
        ];

        foreach ($rows as [$kode, $deskripsi, $satuan, $satuanKubikasi, $weight, $volume, $konversi, $harga, $status]) {
            MasterProduk::updateOrCreate(['kode' => $kode], [
                'deskripsi' => $deskripsi,
                'satuan' => $satuan,
                'satuan_kubikasi' => $satuanKubikasi,
                'weight_kg_karton' => $weight,
                'volume_m3_karton' => $volume,
                'konversi' => $konversi,
                'harga_satuan' => $harga,
                'status' => $status,
            ]);
        }
    }
}
