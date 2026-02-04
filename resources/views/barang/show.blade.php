<x-app-layout>
<x-slot name="header">Detail Barang</x-slot>

<div class="p-6">
<p><b>Nama:</b> {{ $barang->nama_barang }}</p>
<p><b>Kategori:</b> {{ $barang->kategori }}</p>
<p><b>Lokasi:</b> {{ $barang->lokasi }}</p>
<p><b>Status:</b> {{ $barang->status }}</p>
<p><b>Pelapor:</b> {{ $barang->user->name }}</p>
<p><b>Keterangan:</b> {{ $barang->keterangan }}</p>
</div>
</x-app-layout>
