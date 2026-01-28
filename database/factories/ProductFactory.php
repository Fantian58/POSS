<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $purchasePrice = fake()->numberBetween(1000, 10000);
        $sellingPrice = $purchasePrice + fake()->numberBetween(1000, 5000);

        return [
            'category_id' => Category::factory(),
            'name' => fake()->words(2, true),
            'barcode' => fake()->unique()->numerify('##############'),
            'purchase_price' => $purchasePrice,
            'selling_price' => $sellingPrice,
            'stock' => fake()->numberBetween(0, 100),
            'unit' => fake()->randomElement(['pcs', 'porsi', 'gelas', 'bungkus', 'kg']),
        ];
    }
}
