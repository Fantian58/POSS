<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportBackupAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_cannot_access_backup_page(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($user)
            ->get(route('reports.backup'))
            ->assertStatus(403);
    }

    public function test_admin_cannot_access_backup_page(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('reports.backup'))
            ->assertStatus(403);
    }

    public function test_superadmin_can_access_backup_page(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($user)
            ->get(route('reports.backup'))
            ->assertOk()
            ->assertSee('Backup Data Laporan');
    }
}

