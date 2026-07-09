<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Services\KategoriService;

class KategoriController extends Controller
{
    protected $kategoriService;

    public function __construct(KategoriService $kategoriService)
    {
        $this->kategoriService = $kategoriService;
    }

    public function index()
    {
        $keyword = request('search');
        $kategoris = $keyword
            ? $this->kategoriService->search($keyword)
            : $this->kategoriService->getPaginated();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(StoreKategoriRequest $request)
    {
        $this->kategoriService->create($request->validated());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = $this->kategoriService->findById($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(UpdateKategoriRequest $request, $id)
    {
        $this->kategoriService->update($id, $request->validated());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy($id)
    {
        $this->kategoriService->delete($id);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
