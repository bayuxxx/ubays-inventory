@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>

    <div class="grid grid-cols-1 gap-4 mb-8 sm:grid-cols-2 lg:grid-cols-4">
        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $jumlahBarang }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="text-2xl text-blue-600 bi bi-box"></i>
                </div>
            </div>
        </div>
        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Kategori</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $jumlahKategori }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="text-2xl text-green-600 bi bi-tags"></i>
                </div>
            </div>
        </div>
        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Supplier</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $jumlahSupplier }}</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-full">
                    <i class="text-2xl text-orange-600 bi bi-truck"></i>
                </div>
            </div>
        </div>
        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $jumlahTransaksi }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="text-2xl text-purple-600 bi bi-arrow-left-right"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">
                    <i class="bi bi-clock-history me-1 text-blue-600"></i> Barang Terbaru
                </h3>
                <a href="{{ route('barang.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($barangTerbaru as $barang)
                    <div class="flex items-center px-6 py-3">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $barang->nama_barang }}</p>
                            <p class="text-xs text-gray-500">{{ $barang->kategori->nama_kategori ?? '-' }}</p>
                        </div>
                        <span class="text-sm font-semibold text-gray-700">Rp {{ number_format($barang->harga, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500">
                        <i class="block mb-2 text-2xl bi bi-box"></i>
                        Belum ada barang.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">
                    <i class="bi bi-exclamation-triangle me-1 text-yellow-600"></i> Stok Menipis
                </h3>
                <a href="{{ route('barang.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($stokMenipis as $barang)
                    <div class="flex items-center px-6 py-3">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $barang->nama_barang }}</p>
                            <p class="text-xs text-gray-500">{{ $barang->kategori->nama_kategori ?? '-' }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded
                            {{ $barang->stok == 0 ? 'text-red-700 bg-red-100' : 'text-yellow-700 bg-yellow-100' }}">
                            {{ $barang->stok == 0 ? 'Habis' : $barang->stok }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500">
                        <i class="block mb-2 text-2xl bi bi-emoji-smile"></i>
                        Semua stok aman.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">
                    <i class="bi bi-arrow-left-right me-1 text-purple-600"></i> Transaksi Terbaru
                </h3>
                <a href="{{ route('transaksi.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">Barang</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Tipe</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transaksiTerbaru as $t)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-medium text-gray-900">{{ $t->barang->nama_barang ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $t->jumlah }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d/m/Y') }}</td>
                                <td class="px-6 py-3">
                                    @if ($t->tipe === 'masuk')
                                        <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">
                                            <i class="bi bi-arrow-down"></i> Masuk
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">
                                            <i class="bi bi-arrow-up"></i> Keluar
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    <i class="block mb-2 text-2xl bi bi-arrow-left-right"></i>
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
