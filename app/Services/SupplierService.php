<?php

namespace App\Services;

use App\Models\Supplier;

class SupplierService
{
    public function getAll()
    {
        return Supplier::latest()->get();
    }

    public function getPaginated($perPage = 10)
    {
        return Supplier::latest()->paginate($perPage);
    }

    public function search($keyword, $perPage = 10)
    {
        return Supplier::where('nama_supplier', 'like', "%{$keyword}%")
            ->orWhere('alamat', 'like', "%{$keyword}%")
            ->orWhere('telepon', 'like', "%{$keyword}%")
            ->latest()
            ->paginate($perPage);
    }

    public function findById($id)
    {
        return Supplier::findOrFail($id);
    }

    public function create(array $data)
    {
        return Supplier::create($data);
    }

    public function update($id, array $data)
    {
        $supplier = $this->findById($id);
        $supplier->update($data);
        return $supplier;
    }

    public function delete($id)
    {
        $supplier = $this->findById($id);
        return $supplier->delete();
    }
}
