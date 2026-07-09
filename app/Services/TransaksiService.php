<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\Barang;

class TransaksiService
{
    public function getAll()
    {
        return Transaksi::with('barang')->latest()->get();
    }

    public function getPaginated($perPage = 10)
    {
        return Transaksi::with('barang')->latest()->paginate($perPage);
    }

    public function findById($id)
    {
        return Transaksi::with('barang')->findOrFail($id);
    }

    public function create(array $data)
    {
        $barang = Barang::findOrFail($data['barang_id']);

        if ($data['tipe'] === 'keluar' && $barang->stok < $data['jumlah']) {
            throw new \Exception("Stok tidak mencukupi. Stok saat ini: {$barang->stok}");
        }

        // Update stok
        if ($data['tipe'] === 'masuk') {
            $barang->increment('stok', $data['jumlah']);
        } else {
            $barang->decrement('stok', $data['jumlah']);
        }

        return Transaksi::create($data);
    }

    public function delete($id)
    {
        $transaksi = $this->findById($id);
        $barang = $transaksi->barang;

        // Kembalikan stok
        if ($transaksi->tipe === 'masuk') {
            $barang->decrement('stok', $transaksi->jumlah);
        } else {
            $barang->increment('stok', $transaksi->jumlah);
        }

        return $transaksi->delete();
    }
}
