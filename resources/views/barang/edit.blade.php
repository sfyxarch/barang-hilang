<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Barang</h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white shadow rounded">

        {{-- admin edit status --}}
        @if(auth()->user()->role === 'admin')

            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Status</label>
                    <select name="status" class="w-full border rounded p-2">
                        <option value="hilang" @selected($barang->status=='hilang')>Hilang</option>
                        <option value="ditemukan" @selected($barang->status=='ditemukan')>Ditemukan</option>
                        <option value="dikembalikan" @selected($barang->status=='dikembalikan')>Dikembalikan</option>
                    </select>
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update Status
                </button>
            </form>

        {{-- user all edit --}}
        @else

            <form action="{{ route('barang.update',$barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="block mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang"
                           class="w-full border rounded p-2"
                           value="{{ $barang->nama_barang }}" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Kategori</label>
                    <input type="text" name="kategori"
                           class="w-full border rounded p-2"
                           value="{{ $barang->kategori }}" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Lokasi</label>
                    <input type="text" name="lokasi"
                           class="w-full border rounded p-2"
                           value="{{ $barang->lokasi }}" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Tanggal</label>
                    <input type="date" name="tanggal"
                           class="w-full border rounded p-2"
                           value="{{ $barang->tanggal }}" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Status</label>
                    <select name="status" class="w-full border rounded p-2">
                        <option value="hilang" @selected($barang->status=='hilang')>Hilang</option>
                        <option value="ditemukan" @selected($barang->status=='ditemukan')>Ditemukan</option>
                        <option value="dikembalikan" @selected($barang->status=='dikembalikan')>Dikembalikan</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Keterangan</label>
                    <textarea name="keterangan"
                              class="w-full border rounded p-2"
                              rows="3">{{ $barang->keterangan }}</textarea>
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>
            </form>

        @endif
    </div>
</x-app-layout>
