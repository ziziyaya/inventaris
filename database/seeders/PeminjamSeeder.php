<?php

namespace Database\Seeders;

use App\Models\Peminjam; // Pastikan Model Peminjam sudah benar
use Illuminate\Database\Seeder;

class PeminjamSeeder extends Seeder
{
    public function run(): void
    {
        Peminjam::create([
            'nama_peminjam' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'no_hp' => '081234567890'
        ]);

        Peminjam::create([
            'nama_peminjam' => 'Rizky Pratama',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'no_hp' => '081234567891'
        ]);

        Peminjam::create([
            'nama_peminjam' => 'Dinda Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'no_hp' => '081234567892'
        ]);
    }
}
