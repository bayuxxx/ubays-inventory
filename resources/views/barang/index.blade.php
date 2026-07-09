@extends('layouts.admin')

@section('title', 'Barang')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Barang</h1>
        <a href="{{ route('barang.create') }}"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <form action="{{ route('barang.index') }}" method="GET">
                <div class="grid gap-2 sm:grid-cols-3">
                    <input type="text" name="search" placeholder="Cari barang..."
                        value="{{ request('search') }}"
                        class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <select name="kategori_id"
                        class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <div class="flex gap-2">
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            <i class="bi bi-search"></i>
                        </button>
                        @if (request('search') || request('kategori_id'))
                            <a href="{{ route('barang.index') }}"
                                class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Gambar</th>
                        <th class="px-6 py-3">Nama Barang</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Supplier</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3">Harga</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                @if ($barang->gambar)
                                    <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}"
                                        class="object-cover w-12 h-12 rounded">
                                @else
                                    <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded">
                                        <i class="text-lg text-gray-400 bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $barang->nama_barang }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded">
                                    {{ $barang->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-medium rounded
                                    {{ $barang->stok > 10 ? 'text-green-700 bg-green-100' : ($barang->stok > 0 ? 'text-yellow-700 bg-yellow-100' : 'text-red-700 bg-red-100') }}">
                                    {{ $barang->stok }}
                                </span>
                            </td>
                            <td class="px-6 py-4">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('barang.edit', $barang->id) }}"
                                        class="px-3 py-1.5 text-xs font-medium text-white bg-yellow-500 rounded hover:bg-yellow-600">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                        onclick="confirmDelete('{{ $barang->nama_barang }}', '{{ route('barang.destroy', $barang->id) }}')"
                                        class="px-3 py-1.5 text-xs font-medium text-white bg-red-500 rounded hover:bg-red-600">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                <i class="block mb-2 text-3xl bi bi-box"></i>
                                Belum ada barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $barangs->links() }}
        </div>
    </div>
@endsection

@push('scripts')
<script>
function confirmDelete(nama, url) {
    Swal.fire({
        title: 'Hapus ' + nama + '?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Hapus',
        cancelButtonText: '<i class="bi bi-x-lg me-1"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.innerHTML = '@csrf @method('DELETE')';
            form.style.display = 'none';
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
