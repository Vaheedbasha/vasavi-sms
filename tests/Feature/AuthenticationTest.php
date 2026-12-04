<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_is_available_to_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Sign in');
    }

    public function test_active_user_can_sign_in(): void
    {
        $user = User::factory()->create([
            'email' => 'operator@vasavipipes.test',
            'password' => 'secret-password',
        ]);

        $this->post('/login', [
            'email' => 'operator@vasavipipes.test',
            'password' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_sign_in_records_last_login_and_an_audit_entry(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@vasavipipes.test',
            'password' => 'secret-password',
        ]);

        $this->post('/login', [
            'email' => 'admin@vasavipipes.test',
            'password' => 'secret-password',
        ]);

        $this->assertNotNull($user->refresh()->last_login_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.login',
            'actor_user_id' => $user->id,
        ]);
    }

    public function test_inactive_user_cannot_sign_in(): void
    {
        $user = User::factory()->inactive()->create([
            'email' => 'disabled@vasavipipes.test',
            'password' => 'secret-password',
        ]);

        $this->post('/login', [
            'email' => 'disabled@vasavipipes.test',
            'password' => 'secret-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNull($user->refresh()->last_login_at);
    }

    public function test_wrong_password_is_rejected_without_revealing_the_reason(): void
    {
        User::factory()->create([
            'email' => 'operator@vasavipipes.test',
            'password' => 'secret-password',
        ]);

        $response = $this->post('/login', [
            'email' => 'operator@vasavipipes.test',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString(
            'do not match our records',
            session('errors')->first('email'),
        );
    }

    public function test_user_can_sign_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
