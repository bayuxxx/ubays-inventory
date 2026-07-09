<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            [
                'nama_barang' => 'Laptop ASUS ROG',
                'stok' => 10,
                'harga' => 15000000,
                'kategori_id' => 1,
                'supplier_id' => 1,
            ],
            [
                'nama_barang' => 'Smartphone Samsung Galaxy',
                'stok' => 25,
                'harga' => 5000000,
                'kategori_id' => 1,
                'supplier_id' => 1,
            ],
            [
                'nama_barang' => 'Kemeja Putih Pria',
                'stok' => 50,
                'harga' => 150000,
                'kategori_id' => 2,
                'supplier_id' => 2,
            ],
            [
                'nama_barang' => 'Celana Jeans',
                'stok' => 30,
                'harga' => 200000,
                'kategori_id' => 2,
                'supplier_id' => 2,
            ],
            [
                'nama_barang' => 'Kopi Arabika Premium',
                'stok' => 100,
                'harga' => 50000,
                'kategori_id' => 3,
                'supplier_id' => 3,
            ],
            [
                'nama_barang' => 'Pulpen Standard',
                'stok' => 200,
                'harga' => 5000,
                'kategori_id' => 4,
                'supplier_id' => 2,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
