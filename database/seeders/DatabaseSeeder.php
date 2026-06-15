<?php

namespace Database\Seeders;

use App\Models\Bangunan;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use App\Models\Tanah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User Admin (tidak akan duplikat karena pakai updateOrCreate)
        User::updateOrCreate(
            ['email' => 'test@example.com'], // cari berdasarkan email
            [
                'name' => 'Test User',
                'password' => Hash::make('admin123'), // password default
                'role' => 'admin',
            ]
        );

        // Data dummy untuk testing (gunakan factory)
        Tanah::factory(10)->create();
        Bangunan::factory(10)->create();
        Ruangan::factory(10)->create();
        Kategori::factory(10)->create();
        Barang::factory(10)->create();
    }
}
