<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'nama_supplier' => 'PT Maju Jaya',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'telepon' => '021-12345678',
                'email' => 'majujaya@email.com',
            ],
            [
                'nama_supplier' => 'CV Berkah Abadi',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'telepon' => '022-87654321',
                'email' => 'berkah@email.com',
            ],
            [
                'nama_supplier' => 'UD Sinar Terang',
                'alamat' => 'Jl. Ahmad Yani No. 67, Surabaya',
                'telepon' => '031-55554444',
                'email' => 'sinarterang@email.com',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
