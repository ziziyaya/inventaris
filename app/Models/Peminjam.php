<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_peminjam',
        'kelas',
        'jurusan',
        'no_hp'
    ];

    // Relasi ke Peminjaman
    public function peminjamans() {
        return $this->hasMany(Peminjaman::class);
    }
}
