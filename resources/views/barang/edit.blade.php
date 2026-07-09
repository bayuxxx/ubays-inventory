@extends('layouts.admin')

@section('title', 'Edit Barang')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Edit Barang</h1>
        <p class="text-sm text-gray-500">Ubah data barang.</p>
    </div>

    <div class="max-w-lg">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nama_barang" class="block mb-1 text-sm font-medium text-gray-700">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_barang" name="nama_barang"
                        value="{{ old('nama_barang', $barang->nama_barang) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('nama_barang') border-red-500 @enderror"
                        placeholder="Masukkan nama barang">
                    @error('nama_barang')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="kategori_id" class="block mb-1 text-sm font-medium text-gray-700">Kategori <span class="text-red-500">*</span></label>
                    <select id="kategori_id" name="kategori_id"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('kategori_id') border-red-500 @enderror">
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $barang->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="supplier_id" class="block mb-1 text-sm font-medium text-gray-700">Supplier <span class="text-red-500">*</span></label>
                    <select id="supplier_id" name="supplier_id"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('supplier_id') border-red-500 @enderror">
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id', $barang->supplier_id) == $sup->id ? 'selected' : '' }}>
                                {{ $sup->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="stok" class="block mb-1 text-sm font-medium text-gray-700">Stok <span class="text-red-500">*</span></label>
                        <input type="number" id="stok" name="stok"
                            value="{{ old('stok', $barang->stok) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('stok') border-red-500 @enderror"
                            min="0">
                        @error('stok')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="harga" class="block mb-1 text-sm font-medium text-gray-700">Harga <span class="text-red-500">*</span></label>
                        <input type="number" id="harga" name="harga"
                            value="{{ old('harga', $barang->harga) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('harga') border-red-500 @enderror"
                            min="0">
                        @error('harga')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="gambar" class="block mb-1 text-sm font-medium text-gray-700">Gambar</label>
                    @if ($barang->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}"
                                class="object-cover w-20 h-20 rounded">
                        </div>
                    @endif
                    <input type="file" id="gambar" name="gambar"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('gambar') border-red-500 @enderror"
                        accept="image/jpeg,image/png,image/jpg">
                    @error('gambar')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('barang.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
