<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">Daftar Barang</h2>
</x-slot>

<div class="p-6">
    {{-- Tombol tambah laporan (hanya user) --}}
    @can('create', App\Models\Barang::class)
        <a href="{{ route('barang.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
           + Lapor Barang
        </a>
    @endcan

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th>Nama</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Pelapor</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($barang as $item)
            <tr class="border-t">
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ ucfirst($item->status) }}</td>
                <td>{{ $item->user->name }}</td>
                <td>
                    <a href="{{ route('barang.show', $item->id) }}">Detail</a>

                    {{-- Edit --}}
                    @can('update', $item)
                        | <a href="{{ route('barang.edit', $item->id) }}">Edit</a>
                    @endcan

                    {{-- Hapus --}}
                    @can('delete', $item)
                        | <form action="{{ route('barang.destroy', $item->id) }}"
                                method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600"
                              onclick="return confirm('Hapus data?')">
                              Hapus
                            </button>
                        </form>
                    @endcan
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
