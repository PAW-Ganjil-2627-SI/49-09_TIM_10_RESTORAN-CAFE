<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Mohamad Rasya Al Hakim', 'jabatan' => 'Manajer', 'no_kontak' => '081200000001', 'tanggal_bergabung' => '2024-01-15'],
            ['nama' => 'Husnul Qolki', 'jabatan' => 'Chef', 'no_kontak' => '081200000002', 'tanggal_bergabung' => '2024-03-01'],
            ['nama' => 'Ghaisan Muhammad Syazani', 'jabatan' => 'Waiter', 'no_kontak' => '081200000003', 'tanggal_bergabung' => '2024-07-10'],
            ['nama' => 'Imam Fadhil Muzakkir', 'jabatan' => 'Kasir', 'no_kontak' => '081200000004', 'tanggal_bergabung' => '2025-02-05'],
            ['nama' => 'Dafa Rizki Herdansyah', 'jabatan' => 'Lainnya', 'no_kontak' => '081200000005', 'tanggal_bergabung' => '2025-08-20'],
        ];

        foreach ($data as $staff) {
            Staff::updateOrCreate(['no_kontak' => $staff['no_kontak']], $staff);
        }
    }
}