<?php

namespace App\Services;

use App\Models\Kategori;

class KategoriService
{
    public function getAll()
    {
        return Kategori::latest()->get();
    }

    public function getPaginated($perPage = 10)
    {
        return Kategori::latest()->paginate($perPage);
    }

    public function search($keyword, $perPage = 10)
    {
        return Kategori::where('nama_kategori', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->latest()
            ->paginate($perPage);
    }

    public function findById($id)
    {
        return Kategori::findOrFail($id);
    }

    public function create(array $data)
    {
        return Kategori::create($data);
    }

    public function update($id, array $data)
    {
        $kategori = $this->findById($id);
        $kategori->update($data);
        return $kategori;
    }

    public function delete($id)
    {
        $kategori = $this->findById($id);
        return $kategori->delete();
    }
}
