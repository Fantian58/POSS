<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_create_transaction(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
            'selling_price' => 10000,
        ]);

        $response = $this->actingAs($cashier)->postJson('/transactions', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
            'payment_amount' => 25000,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('transactions', [
            'user_id' => $cashier->id,
            'total_price' => 20000,
            'payment_amount' => 25000,
            'change_amount' => 5000,
        ]);

        // Check stock is reduced
        $product->refresh();
        $this->assertEquals(8, $product->stock);
    }

    public function test_transaction_fails_when_stock_insufficient(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $response = $this->actingAs($cashier)->postJson('/transactions', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10,
                ],
            ],
            'payment_amount' => 100000,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('transactions', [
            'user_id' => $cashier->id,
        ]);
    }

    public function test_transaction_fails_when_payment_insufficient(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
            'selling_price' => 10000,
        ]);

        $response = $this->actingAs($cashier)->postJson('/transactions', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
            'payment_amount' => 10000, // Less than total (20000)
        ]);

        $response->assertStatus(422);
    }
}
