<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Services\SupplierService;

class SupplierController extends Controller
{
    protected $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->supplierService = $supplierService;
    }

    public function index()
    {
        $keyword = request('search');
        $suppliers = $keyword
            ? $this->supplierService->search($keyword)
            : $this->supplierService->getPaginated();

        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        $this->supplierService->create($request->validated());
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = $this->supplierService->findById($id);
        return view('supplier.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, $id)
    {
        $this->supplierService->update($id, $request->validated());
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diubah.');
    }

    public function destroy($id)
    {
        $this->supplierService->delete($id);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
