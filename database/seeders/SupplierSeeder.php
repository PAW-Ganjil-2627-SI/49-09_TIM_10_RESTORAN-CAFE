<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['CV Sayur Makmur', 'Jl. Merdeka No. 10, Banjar', '081200000001', 'Segar'],
            ['UD Beras Sejahtera', 'Jl. Pasar Baru No. 5, Ciamis', '081200000002', 'Kering'],
            ['PT Sumber Pangan', 'Jl. Industri No. 21, Tasikmalaya', '081200000003', 'Segar dan Kering'],
            ['Toko Daging Berkah', 'Jl. Pahlawan No. 8, Banjar', '081200000004', 'Segar'],
            ['CV Kopi Nusantara', 'Jl. Asia Afrika No. 15, Bandung', '081200000005', 'Kering'],
        ];

        foreach ($data as [$nama, $alamat, $kontak, $jenis]) {
            Supplier::updateOrCreate(
                ['nama_supplier' => $nama],
                ['alamat' => $alamat, 'no_kontak' => $kontak, 'jenis_pasokan' => $jenis]
            );
        }
    }
}
