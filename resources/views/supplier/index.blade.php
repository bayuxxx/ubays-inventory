@extends('layouts.admin')

@section('title', 'Supplier')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Supplier</h1>
        <a href="{{ route('supplier.create') }}"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
            <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <form action="{{ route('supplier.index') }}" method="GET">
                <div class="flex gap-2">
                    <input type="text" name="search" placeholder="Cari supplier..."
                        value="{{ request('search') }}"
                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        <i class="bi bi-search"></i>
                    </button>
                    @if (request('search'))
                        <a href="{{ route('supplier.index') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Supplier</th>
                        <th class="px-6 py-3">Alamat</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $supplier->nama_supplier }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $supplier->alamat }}</td>
                            <td class="px-6 py-4">{{ $supplier->telepon }}</td>
                            <td class="px-6 py-4">{{ $supplier->email ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('supplier.edit', $supplier->id) }}"
                                        class="px-3 py-1.5 text-xs font-medium text-white bg-yellow-500 rounded hover:bg-yellow-600">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                        onclick="confirmDelete('{{ $supplier->nama_supplier }}', '{{ route('supplier.destroy', $supplier->id) }}')"
                                        class="px-3 py-1.5 text-xs font-medium text-white bg-red-500 rounded hover:bg-red-600">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                <i class="block mb-2 text-3xl bi bi-truck"></i>
                                Belum ada supplier.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $suppliers->links() }}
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
