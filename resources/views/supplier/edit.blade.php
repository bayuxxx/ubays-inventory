@extends('layouts.admin')

@section('title', 'Edit Supplier')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Edit Supplier</h1>
        <p class="text-sm text-gray-500">Ubah data supplier.</p>
    </div>

    <div class="max-w-lg">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <form action="{{ route('supplier.update', $supplier->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nama_supplier" class="block mb-1 text-sm font-medium text-gray-700">Nama Supplier <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_supplier" name="nama_supplier"
                        value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('nama_supplier') border-red-500 @enderror"
                        placeholder="Masukkan nama supplier">
                    @error('nama_supplier')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="alamat" class="block mb-1 text-sm font-medium text-gray-700">Alamat <span class="text-red-500">*</span></label>
                    <textarea id="alamat" name="alamat" rows="3"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('alamat') border-red-500 @enderror"
                        placeholder="Masukkan alamat">{{ old('alamat', $supplier->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="telepon" class="block mb-1 text-sm font-medium text-gray-700">Telepon <span class="text-red-500">*</span></label>
                    <input type="text" id="telepon" name="telepon"
                        value="{{ old('telepon', $supplier->telepon) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('telepon') border-red-500 @enderror"
                        placeholder="Masukkan nomor telepon">
                    @error('telepon')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $supplier->email) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                        placeholder="Masukkan email (opsional)">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('supplier.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
