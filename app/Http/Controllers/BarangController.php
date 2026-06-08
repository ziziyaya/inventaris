<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. Tampil Semua Data
    public function index() {
        $barangs = \App\Models\Barang::all();
        return view('barangs.index', compact('barangs'));
    }

    // 2. Tampilkan Form Tambah
   public function create() {
    return view('barangs.create');
}

public function store(Request $request) {
    $request->validate([
        'nama_barang' => 'required',
        'kategori_barang' => 'required',
        'stok' => 'required|integer',
        'kondisi_barang' => 'required',
    ]);
    \App\Models\Barang::create($request->all());
    return redirect()->route('barangs.index')->with('success', 'Barang ditambah!');
}

public function edit(int $id) {
    $barang = \App\Models\Barang::findOrFail($id);
    return view('barangs.edit', compact('barang'));
}

public function show(int $id) {
    $barang = \App\Models\Barang::findOrFail($id);
    return view('barangs.show', compact('barang'));
}

public function update(Request $request,int $id) {
    $barang = \App\Models\Barang::findOrFail($id);
    $barang->update($request->all());
    return redirect()->route('barangs.index')->with('success', 'Barang diupdate!');
}

public function destroy(int $id) {
    \App\Models\Barang::findOrFail($id)->delete();
    return redirect()->route('barangs.index')->with('success', 'Barang dihapus!');
}
}
