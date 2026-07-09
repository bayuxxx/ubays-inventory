<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBarang = Barang::count();
        $jumlahKategori = Kategori::count();
        $jumlahSupplier = Supplier::count();
        $jumlahTransaksi = Transaksi::count();

        $barangTerbaru = Barang::with('kategori')->latest()->take(5)->get();
        $stokMenipis = Barang::where('stok', '<=', 10)->orderBy('stok')->take(5)->get();
        $transaksiTerbaru = Transaksi::with('barang')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'jumlahBarang',
            'jumlahKategori',
            'jumlahSupplier',
            'jumlahTransaksi',
            'barangTerbaru',
            'stokMenipis',
            'transaksiTerbaru'
        ));
    }
}
