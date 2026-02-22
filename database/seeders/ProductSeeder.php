<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // Kategori: Kopi
            ['name' => 'Kopi Susu Aren Ogut', 'category' => 'Kopi', 'price' => 22000, 'is_available' => true],
            ['name' => 'Americano Dingin', 'category' => 'Kopi', 'price' => 18000, 'is_available' => true],
            ['name' => 'Caramel Macchiato', 'category' => 'Kopi', 'price' => 28000, 'is_available' => true],
            
            // Kategori: Non-Kopi
            ['name' => 'Matcha Latte', 'category' => 'Non-Kopi', 'price' => 25000, 'is_available' => true],
            ['name' => 'Red Velvet Cold', 'category' => 'Non-Kopi', 'price' => 25000, 'is_available' => true],
            ['name' => 'Lychee Tea', 'category' => 'Non-Kopi', 'price' => 20000, 'is_available' => true],
            
            // Kategori: Camilan
            ['name' => 'Roti Bakar Coklat Keju', 'category' => 'Camilan', 'price' => 25000, 'is_available' => true],
            ['name' => 'Kentang Goreng (Fries)', 'category' => 'Camilan', 'price' => 20000, 'is_available' => true],
            ['name' => 'Platter Ogut', 'category' => 'Camilan', 'price' => 35000, 'is_available' => true],
            
            // Menu Kosong / Habis (Untuk tes tampilan UI)
            ['name' => 'Croissant Butter', 'category' => 'Pastry', 'price' => 30000, 'is_available' => false],
        ];

        foreach ($menus as $menu) {
            Product::create($menu);
        }
    }
}
