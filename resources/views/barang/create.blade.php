<x-app-layout>
<x-slot name="header">Tambah Laporan</x-slot>

<form action="{{ route('barang.store') }}" method="POST" class="p-6">
@csrf

<input type="text" name="nama_barang" placeholder="Nama Barang" required>
<input type="text" name="kategori" placeholder="Kategori" required>
<input type="text" name="lokasi" placeholder="Lokasi" required>
<input type="date" name="tanggal" required>

<textarea name="keterangan" placeholder="Keterangan"></textarea>

<button class="bg-green-600 text-white px-4 py-2 mt-2">
Simpan
</button>
</form>
</x-app-layout>
