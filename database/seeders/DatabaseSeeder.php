<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
        PeminjamSeeder::class,
        BarangSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Zia Admin',
            'email' => 'adminzia@gmail.com',
            'password' => Hash::make('zia55555'),
            'role' => 'admin',
        ]);
    }
}
