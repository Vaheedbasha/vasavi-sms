<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_reach_admin_settings(): void
    {
        $this->get('/admin/settings')->assertRedirect(route('login'));
    }

    public function test_stores_operator_is_forbidden_from_admin_settings(): void
    {
        $operator = User::factory()->create();

        $this->actingAs($operator)
            ->get('/admin/settings')
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('Application Settings')
            ->assertSee('Asia/Kolkata');
    }

    public function test_stores_operator_can_open_the_dashboard(): void
    {
        $operator = User::factory()->create();

        $this->actingAs($operator)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Stores Operator');
    }
}
