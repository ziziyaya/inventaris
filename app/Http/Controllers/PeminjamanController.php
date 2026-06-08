<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['barang', 'peminjam'])->get();
        return view('peminjamans.index', compact('peminjamans'));
    }

   public function create()
{
    $peminjams = \App\Models\Peminjam::all(); // Mengambil data peminjam
    $barangs = \App\Models\Barang::all();     // Mengambil data barang

    // Pastikan kedua variabel ini disertakan dalam compact()
    return view('peminjamans.create', compact('peminjams', 'barangs'));
}
    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required',
            'barang_id' => 'required',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Validasi Stok
        if ($barang->stok < $request->jumlah_pinjam) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        // Kurangi Stok
        $barang->stok -= $request->jumlah_pinjam;
        $barang->save();

        // Simpan Data
        Peminjaman::create($request->all());

        return redirect()->route('peminjamans.index')->with('success', 'Berhasil meminjam!');
    }

    public function edit(int $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjams = Peminjam::all();
        $barangs = Barang::all();

        return view('peminjamans.edit', compact('peminjaman', 'peminjams', 'barangs'));
    }

    public function update(Request $request,int $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barang = Barang::findOrFail($peminjaman->barang_id);

        // Jika status diubah ke 'Dikembalikan'
        if ($request->status_peminjaman == 'Dikembalikan' && $peminjaman->status_peminjaman !== 'Dikembalikan') {
            $barang->stok += $peminjaman->jumlah_pinjam;
            $barang->save();
        }

        $peminjaman->status_peminjaman = $request->status_peminjaman;
        $peminjaman->tanggal_kembali = $request->tanggal_kembali ?? now();
        $peminjaman->save();

        return redirect()->route('peminjamans.index')->with('success', 'Status diperbarui!');
    }

    public function destroy(int $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Jika dihapus saat status masih 'Dipinjam', balikan stok
        if ($peminjaman->status_peminjaman === 'Dipinjam') {
            $barang = Barang::findOrFail($peminjaman->barang_id);
            $barang->stok += $peminjaman->jumlah_pinjam;
            $barang->save();
        }

        $peminjaman->delete();
        return redirect()->route('peminjamans.index')->with('success', 'Data dihapus!');
    }
}
