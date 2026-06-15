<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with(['kategori', 'ruangan'])->get();
        return view('barang.index', ['items' => $barang]);
    }

    public function create()
    {
        $kategori = Kategori::all();
        $ruangan = Ruangan::all();

        return view('barang.create', [
            'kategori' => $kategori,
            'ruangan'  => $ruangan
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang'     => 'required|string',
            'kode_inventaris' => 'required|string',
            'kategori_id'     => 'required|integer',
            'ruangan_id'      => 'required|integer',
            'tahun_pengadaan' => 'required|integer',
            'sumber_dana'     => 'required|string',
            'kondisi'         => 'required|string',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Data Berhasil Ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $barang   = Barang::findOrFail($id);
        $kategori = Kategori::all();
        $ruangan  = Ruangan::all();

        return view('barang.edit', [
            'barang'   => $barang,
            'kategori' => $kategori,
            'ruangan'  => $ruangan
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_barang'     => 'required|string',
            'kode_inventaris' => 'required|string',
            'kategori_id'     => 'required|integer',
            'ruangan_id'      => 'required|integer',
            'tahun_pengadaan' => 'required|integer',
            'sumber_dana'     => 'required|string',
            'kondisi'         => 'required|string',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Data Berhasil Diubah!');
    }

    public function destroy(string $id)
    {
        Barang::destroy($id);
        return redirect()->route('barang.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
