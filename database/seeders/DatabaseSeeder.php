<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat akun Admin default
        User::factory()->create([
            'name' => 'Admin Cafe Ogut',
            'email' => 'admin@ogut.com',
            'password' => Hash::make('password123'), // Password default
            'role' => 'admin',
        ]);

        // 2. Memanggil data dummy Produk/Menu
        $this->call([
            ProductSeeder::class,
        ]);
    }
}
