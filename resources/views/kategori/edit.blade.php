@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Edit Kategori</h1>
        <p class="text-sm text-gray-500">Ubah data kategori.</p>
    </div>

    <div class="max-w-lg">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nama_kategori" class="block mb-1 text-sm font-medium text-gray-700">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_kategori" name="nama_kategori"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('nama_kategori') border-red-500 @enderror"
                        placeholder="Masukkan nama kategori">
                    @error('nama_kategori')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="block mb-1 text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi') border-red-500 @enderror"
                        placeholder="Masukkan deskripsi (opsional)">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('kategori.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
