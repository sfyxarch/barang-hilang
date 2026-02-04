<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">Dashboard Admin</h2>
</x-slot>

<div class="p-6 grid grid-cols-4 gap-4">
    <div class="bg-gray-200 p-4 rounded">
        <h3>Total Laporan</h3>
        <p class="text-2xl">{{ $total }}</p>
    </div>

    <div class="bg-red-200 p-4 rounded">
        <h3>Hilang</h3>
        <p class="text-2xl">{{ $hilang }}</p>
    </div>

    <div class="bg-yellow-200 p-4 rounded">
        <h3>Ditemukan</h3>
        <p class="text-2xl">{{ $ditemukan }}</p>
    </div>

    <div class="bg-green-200 p-4 rounded">
        <h3>Dikembalikan</h3>
        <p class="text-2xl">{{ $dikembalikan }}</p>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="col-span-4 mt-6 bg-white shadow rounded p-6">
        <h3 class="text-lg font-semibold mb-4">Semua Laporan</h3>

        @if($laporan->count())
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">Nama Barang</th>
                            <th class="p-3 text-left">Kategori</th>
                            <th class="p-3 text-left">Pelapor</th>
                            <th class="p-3 text-center">Tanggal</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-left">Keterangan</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporan as $item)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ $item->nama_barang }}</td>
                            <td class="p-3">{{ $item->kategori }}</td>
                            <td class="p-3">{{ $item->user->name }}</td>

                            <td class="p-3 text-center">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                            </td>

                            <td class="p-3 text-center">
                                <span class="px-2 py-1 rounded text-white text-xs
                                    @if($item->status === 'hilang') bg-red-500
                                    @elseif($item->status === 'ditemukan') bg-yellow-500
                                    @else bg-green-600
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="p-3 max-w-xs truncate"
                                title="{{ $item->keterangan }}">
                                {{ $item->keterangan ?? '-' }}
                            </td>

                            <td class="p-3 text-center space-x-3">
                                <a href="{{ route('barang.edit',$item->id) }}"
                                   class="text-blue-600 hover:underline">
                                    Edit Status
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $laporan->links() }}
                </div>
            </div>
        @else
            <p class="text-gray-500">Belum ada laporan.</p>
        @endif
    </div>

</div>
</x-app-layout>
