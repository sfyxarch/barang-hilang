<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::with('user')->latest()->get();
        return view('barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Barang::create([
            ...$request->validate([
                'nama_barang'=>'required',
                'kategori'=>'required',
                'lokasi'=>'required',
                'tanggal'=>'required|date',
                'keterangan'=>'nullable'
            ]),
            'status' => 'hilang',
            'user_id' => auth()->id()
        ]);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        if (auth()->user()->role === 'admin') {
        // admin hanya status
        $request->validate([
            'status' => 'required|in:hilang,ditemukan,dikembalikan'
        ]);

        $barang->update([
            'status' => $request->status
        ]);
        } else {
            // user all edit
            $data = $request->validate([
                'nama_barang' => 'required',
                'kategori' => 'required',
                'lokasi' => 'required',
                'status' => 'required',
                'keterangan' => 'nullable',
            ]);

            $barang->update($data);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
