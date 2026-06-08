<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    use HasFactory;
    protected $fillable = [
        'peminjam_id',
        'barang_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'jumlah_pinjam',
        'status_peminjaman'
    ];

    // Relasi ke Barang
    public function barang() {
        return $this->belongsTo(Barang::class);
    }

    // Relasi ke Peminjam
    public function peminjam() {
        return $this->belongsTo(Peminjam::class);
    }
}
