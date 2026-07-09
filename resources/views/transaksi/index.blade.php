@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Transaksi</h1>
        <a href="{{ route('transaksi.create') }}"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
            <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Barang</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Tipe</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $transaksi->barang->nama_barang ?? '-' }}
                            </td>
                            <td class="px-6 py-4">{{ $transaksi->jumlah }}</td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                @if ($transaksi->tipe === 'masuk')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">
                                        <i class="bi bi-arrow-down"></i> Masuk
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">
                                        <i class="bi bi-arrow-up"></i> Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <button type="button"
                                    onclick="confirmDelete('transaksi ini', '{{ route('transaksi.destroy', $transaksi->id) }}')"
                                    class="px-3 py-1.5 text-xs font-medium text-white bg-red-500 rounded hover:bg-red-600">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                <i class="block mb-2 text-3xl bi bi-arrow-left-right"></i>
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $transaksis->links() }}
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
