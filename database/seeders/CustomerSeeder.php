<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         foreach ([
            ['WSDERT', 'Ibu', 'SANDRA', 'KTP','123456789', 'PT MAKMUR SEJAHTERA','Surabaya','Surabaya', '0310000001', 'purchasing@makmur.test','23456', 1],
            ['EDVFRT', 'Bapak', 'ABDUR', 'KTP','234567891', 'CV SENTOSA ABADI','Sidoarjo','Sidoarjo', '0310000002', 'admin@sentosa.test','34567', 1],
            ['THNMJY','Ibu', 'MELLY', 'KTP','345678912', 'PT BERKAH MEDIKA', 'Malang','Malang', '0341000003', 'procurement@berkah.test','45678', 1],
        ] as [$kode, $gelar , $nama_customer, $identitas, $identitasNumber, $nama_perusahaan, $alamat, $shipping_address, $telepon, $email, $npwp, $status]) {
            Customer::firstOrCreate(['kode' => $kode], compact('nama_customer','identitas','identitasNumber','alamat', 'shipping_address', 'telepon', 'email', 'npwp', 'status'));
        }
    }
}
