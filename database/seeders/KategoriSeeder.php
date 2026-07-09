<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Barang-barang elektronik'],
            ['nama_kategori' => 'Pakaian', 'deskripsi' => 'Pakaian pria dan wanita'],
            ['nama_kategori' => 'Makanan & Minuman', 'deskripsi' => 'Produk makanan dan minuman'],
            ['nama_kategori' => 'Alat Tulis', 'deskripsi' => 'Peralatan kantor dan sekolah'],
            ['nama_kategori' => 'Kesehatan', 'deskripsi' => 'Produk kesehatan dan kecantikan'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
