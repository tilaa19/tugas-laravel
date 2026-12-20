<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            ['name' => 'Elektronik', 'description' => 'Produk perangkat elektronik dan gadget'],
            ['name' => 'Makanan & Minuman', 'description' => 'Produk konsumsi makanan dan minuman'],
            ['name' => 'Fashion', 'description' => 'Pakaian, sepatu, dan aksesoris'],
            ['name' => 'Alat Tulis', 'description' => 'Perlengkapan kantor dan alat tulis sekolah'],
            ['name' => 'Rumah Tangga', 'description' => 'Kebutuhan dan peralatan rumah tangga'],
        ];

        foreach ($defaults as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
