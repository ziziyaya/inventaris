<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PeminjamanController;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalBarang = Barang::count();
    $sedangDipinjam = Peminjaman::where('status_peminjaman', 'Dipinjam')->count();
    $stokTersedia = Barang::sum('stok');

    return view('dashboard', compact('totalBarang', 'sedangDipinjam', 'stokTersedia'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource routes for inventory
    Route::resource('barangs', BarangController::class);
    Route::get('peminjams', [PeminjamController::class, 'index'])->name('peminjams.index');
    Route::resource('peminjamans', PeminjamanController::class)->except(['show']);
});

require __DIR__.'/auth.php';
