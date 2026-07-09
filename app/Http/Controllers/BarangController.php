<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Services\BarangService;

class BarangController extends Controller
{
    protected $barangService;

    public function __construct(BarangService $barangService)
    {
        $this->barangService = $barangService;
    }

    public function index()
    {
        $keyword = request('search');
        $kategoriId = request('kategori_id');
        $kategoris = Kategori::all();

        $barangs = $keyword || $kategoriId
            ? $this->barangService->search($keyword ?? '', 10, $kategoriId)
            : $this->barangService->getPaginated();

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        return view('barang.create', compact('kategoris', 'suppliers'));
    }

    public function store(StoreBarangRequest $request)
    {
        $this->barangService->create($request->validated());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = $this->barangService->findById($id);
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        return view('barang.edit', compact('barang', 'kategoris', 'suppliers'));
    }

    public function update(UpdateBarangRequest $request, $id)
    {
        $this->barangService->update($id, $request->validated());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diubah.');
    }

    public function destroy($id)
    {
        $this->barangService->delete($id);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
