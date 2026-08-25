<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_approved_users_can_authenticate(): void
    {
        $user = User::factory()->create([
            'role' => 'seeker',
            'status' => 'approved',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_pending_contributors_cannot_authenticate_and_see_clear_status_message(): void
    {
        $user = User::factory()->create([
            'role' => 'contributor',
            'status' => 'pending',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_rejected_contributors_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'role' => 'contributor',
            'status' => 'rejected',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_contributor_can_check_application_status(): void
    {
        $user = User::factory()->create([
            'role' => 'contributor',
            'status' => 'pending',
        ]);

        $response = $this->post('/check-request-status', [
            'email' => $user->email,
        ]);

        $response->assertSessionHas('status_check_result');
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
