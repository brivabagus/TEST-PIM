<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterEkspedisi;

class MasterEkspedisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['SAMUDRA INDO PERSADA', null, 865000, 1],
            ['CIPTA SAMUDRA LESTARI', null, 700000, 1],
            ['DEPO SRIL KALIMAS BARU', null, 750000, 1],
            ['KK EKSPRESS', 3800, 810000, 1],
            ['LINTAS SAMUDERA JAYA', 3200, null, 1],
        ];

        foreach ($rows as [$nama, $kg, $m3, $status]) {
            MasterEkspedisi::updateOrCreate(['nama_ekspedisi' => $nama], [
                'tarif_kg' => $kg,
                'tarif_m3' => $m3,
                'status' => $status,
            ]);
        }
    }
}
