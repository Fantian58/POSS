<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            ['name' => 'Makanan'],
            ['name' => 'Minuman'],
            ['name' => 'Snack'],
            ['name' => 'ATK'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Nasi Goreng',
                'barcode' => '1234567890123',
                'purchase_price' => 8000,
                'selling_price' => 12000,
                'stock' => 50,
                'unit' => 'porsi',
            ],
            [
                'category_id' => 1,
                'name' => 'Mie Ayam',
                'barcode' => '1234567890124',
                'purchase_price' => 7000,
                'selling_price' => 11000,
                'stock' => 40,
                'unit' => 'porsi',
            ],
            [
                'category_id' => 2,
                'name' => 'Es Teh',
                'barcode' => '1234567890125',
                'purchase_price' => 2000,
                'selling_price' => 5000,
                'stock' => 100,
                'unit' => 'gelas',
            ],
            [
                'category_id' => 2,
                'name' => 'Es Jeruk',
                'barcode' => '1234567890126',
                'purchase_price' => 3000,
                'selling_price' => 6000,
                'stock' => 80,
                'unit' => 'gelas',
            ],
            [
                'category_id' => 3,
                'name' => 'Keripik',
                'barcode' => '1234567890127',
                'purchase_price' => 5000,
                'selling_price' => 8000,
                'stock' => 30,
                'unit' => 'bungkus',
            ],
            [
                'category_id' => 4,
                'name' => 'Pensil',
                'barcode' => '1234567890128',
                'purchase_price' => 2000,
                'selling_price' => 3000,
                'stock' => 20,
                'unit' => 'buah',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
