<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecycleBinAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_access_recycle_bin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('recycle-bin.users'))
            ->assertStatus(403);
    }

    public function test_superadmin_can_restore_and_force_delete_category(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $category = Category::create(['name' => 'Test']);
        $category->deleted_by = $superadmin->id;
        $category->save();
        $category->delete();

        $this->actingAs($superadmin)
            ->post(route('recycle-bin.categories.restore', $category->id))
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'deleted_at' => null, 'deleted_by' => null]);

        $category->deleted_by = $superadmin->id;
        $category->save();
        $category->delete();

        $this->actingAs($superadmin)
            ->post(route('recycle-bin.categories.force-delete', $category->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_superadmin_can_restore_and_force_delete_product(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $cat = Category::create(['name' => 'C1']);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'P1',
            'barcode' => '2012345678905',
            'purchase_price' => 1,
            'selling_price' => 2,
            'stock' => 1,
            'unit' => 'pcs',
        ]);
        $product->deleted_by = $superadmin->id;
        $product->save();
        $product->delete();

        $this->actingAs($superadmin)
            ->post(route('recycle-bin.products.restore', $product->id))
            ->assertRedirect();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'deleted_at' => null, 'deleted_by' => null]);

        $product->deleted_by = $superadmin->id;
        $product->save();
        $product->delete();

        $this->actingAs($superadmin)
            ->post(route('recycle-bin.products.force-delete', $product->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}

