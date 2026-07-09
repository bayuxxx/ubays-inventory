<?php

namespace App\Services;

use App\Models\Barang;
use Illuminate\Support\Facades\Storage;

class BarangService
{
    public function getAll()
    {
        return Barang::with(['kategori', 'supplier'])->latest()->get();
    }

    public function getPaginated($perPage = 10)
    {
        return Barang::with(['kategori', 'supplier'])->latest()->paginate($perPage);
    }

    public function search($keyword, $perPage = 10, $kategoriId = null)
    {
        $query = Barang::with(['kategori', 'supplier'])
            ->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%{$keyword}%");
            });

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById($id)
    {
        return Barang::with(['kategori', 'supplier'])->findOrFail($id);
    }

    public function create(array $data)
    {
        if (isset($data['gambar']) && $data['gambar'] instanceof \Illuminate\Http\UploadedFile) {
            $data['gambar'] = $data['gambar']->store('barang', 'public');
        }

        return Barang::create($data);
    }

    public function update($id, array $data)
    {
        $barang = $this->findById($id);

        if (isset($data['gambar']) && $data['gambar'] instanceof \Illuminate\Http\UploadedFile) {
            // Hapus gambar lama jika ada
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $data['gambar']->store('barang', 'public');
        } else {
            unset($data['gambar']);
        }

        $barang->update($data);
        return $barang;
    }

    public function delete($id)
    {
        $barang = $this->findById($id);

        // Hapus gambar jika ada
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }

        return $barang->delete();
    }
}
