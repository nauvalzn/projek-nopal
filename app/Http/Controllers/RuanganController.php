<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Bangunan;
use Illuminate\Http\Request;


class RuanganController extends Controller
{
    public function index()
    {
        $ruangan = Ruangan::with('bangunan')->get();
        return view('ruangan.index', ['items' => $ruangan]);
    }

  public function create()
{
    $bangunan = Bangunan::all();
    return view('ruangan.create', compact('bangunan'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'kode_ruangan' => 'required|string|max:255|unique:ruangan,kode_ruangan',
            'bangunan_id'  => 'required|exists:bangunan,id',
            'lantai'       => 'nullable|integer',
        ]);

        Ruangan::create($validated);

        return redirect()->route('ruangan.index')->with('success', 'Data Berhasil Ditambahkan!');
    }

    public function show(string $id)
    {
        $ruangan = Ruangan::with('bangunan','barang')->findOrFail($id);
        return view('ruangan.show', compact('ruangan'));
    }

    public function edit(string $id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $bangunans = Bangunan::all();
        return view('ruangan.edit', compact('ruangan','bangunans'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'kode_ruangan' => "required|string|max:255|unique:ruangan,kode_ruangan,{$id}",
            'bangunan_id'  => 'required|exists:bangunan,id',
            'lantai'       => 'nullable|integer',
        ]);

        $ruangan = Ruangan::findOrFail($id);
        $ruangan->update($validated);

        return redirect()->route('ruangan.index')->with('success', 'Data Berhasil Diubah!');
    }

    public function destroy(string $id)
    {
        Ruangan::destroy($id);
        return redirect()->route('ruangan.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
