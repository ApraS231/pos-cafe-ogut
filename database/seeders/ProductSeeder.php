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
            [
                'name' => 'Kopi Susu Aren Ogut',
                'category' => 'Kopi',
                'price' => 22000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=1000&auto=format&fit=crop'
            ],
            [
                'name' => 'Americano Dingin',
                'category' => 'Kopi',
                'price' => 18000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?q=80&w=1000&auto=format&fit=crop'
            ],
            [
                'name' => 'Caramel Macchiato',
                'category' => 'Kopi',
                'price' => 28000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1485808191679-5f8c7c8606f7?q=80&w=1000&auto=format&fit=crop'
            ],
            
            // Kategori: Non-Kopi
            [
                'name' => 'Matcha Latte',
                'category' => 'Non-Kopi',
                'price' => 25000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?q=80&w=1000&auto=format&fit=crop'
            ],
            [
                'name' => 'Red Velvet Cold',
                'category' => 'Non-Kopi',
                'price' => 25000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?q=80&w=1000&auto=format&fit=crop'
            ],
            [
                'name' => 'Lychee Tea',
                'category' => 'Non-Kopi',
                'price' => 20000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=1000&auto=format&fit=crop'
            ],
            
            // Kategori: Camilan
            [
                'name' => 'Roti Bakar Coklat Keju',
                'category' => 'Camilan',
                'price' => 25000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1586190848861-99c8a3fb7ea5?q=80&w=1000&auto=format&fit=crop'
            ],
            [
                'name' => 'Kentang Goreng (Fries)',
                'category' => 'Camilan',
                'price' => 20000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1573080496987-a199f8cd4054?q=80&w=1000&auto=format&fit=crop'
            ],
            [
                'name' => 'Platter Ogut',
                'category' => 'Camilan',
                'price' => 35000,
                'is_available' => true,
                'image' => 'https://images.unsplash.com/photo-1606755456884-fa6d22080875?q=80&w=1000&auto=format&fit=crop'
            ],
            
            // Menu Kosong
            [
                'name' => 'Croissant Butter',
                'category' => 'Pastry',
                'price' => 30000,
                'is_available' => false,
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=1000&auto=format&fit=crop'
            ],
        ];

        foreach ($menus as $menu) {
            Product::create($menu);
        }
    }
}
