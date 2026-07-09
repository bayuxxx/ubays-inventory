@extends('layouts.admin')

@section('title', 'Tambah Transaksi')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Tambah Transaksi</h1>
        <p class="text-sm text-gray-500">Catat transaksi barang masuk atau keluar.</p>
    </div>

    <div class="max-w-lg">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <form action="{{ route('transaksi.store') }}" method="POST" class="p-6">
                @csrf

                <div class="mb-4">
                    <label for="barang_id" class="block mb-1 text-sm font-medium text-gray-700">Barang <span class="text-red-500">*</span></label>
                    <select id="barang_id" name="barang_id"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('barang_id') border-red-500 @enderror">
                        <option value="">Pilih Barang</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="tipe" class="block mb-1 text-sm font-medium text-gray-700">Tipe Transaksi <span class="text-red-500">*</span></label>
                    <select id="tipe" name="tipe"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('tipe') border-red-500 @enderror">
                        <option value="">Pilih Tipe</option>
                        <option value="masuk" {{ old('tipe') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                        <option value="keluar" {{ old('tipe') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                    </select>
                    @error('tipe')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="jumlah" class="block mb-1 text-sm font-medium text-gray-700">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" id="jumlah" name="jumlah"
                        value="{{ old('jumlah') }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('jumlah') border-red-500 @enderror"
                        min="1" placeholder="Masukkan jumlah">
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="tanggal_transaksi" class="block mb-1 text-sm font-medium text-gray-700">Tanggal Transaksi <span class="text-red-500">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi"
                        value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('tanggal_transaksi') border-red-500 @enderror">
                    @error('tanggal_transaksi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('transaksi.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
