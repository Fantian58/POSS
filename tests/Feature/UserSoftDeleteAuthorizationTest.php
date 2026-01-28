<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSoftDeleteAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_soft_delete_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $target))
            ->assertStatus(403);
    }

    public function test_superadmin_can_soft_delete_users(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $target = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($superadmin)
            ->delete(route('users.destroy', $target))
            ->assertRedirect(route('users.index'));

        $this->assertSoftDeleted('users', ['id' => $target->id]);
    }
}

