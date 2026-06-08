<?php

namespace App\Http\Controllers;

use App\Models\Peminjam; // Pastikan model sudah di-import

class PeminjamController extends Controller
{
    public function index()
    {
        // Ambil semua data dari seeder
        $peminjams = Peminjam::all();

        // Kirim ke view
        return view('peminjams.index', compact('peminjams'));
    }
}
