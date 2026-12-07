<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\AccessRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_seekers_can_register_instantly(): void
    {
        $response = $this->post('/register', [
            'name' => 'Seeker John',
            'email' => 'seeker@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'seeker',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'seeker@example.com',
            'role' => 'seeker',
            'status' => 'approved',
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_contributors_can_submit_access_request_and_wait_for_admin_approval(): void
    {
        $response = $this->post('/register', [
            'name' => 'Chef Mario',
            'email' => 'chef@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'contributor',
            'specialty' => 'Professional Executive Chef',
            'bio' => '10 years experience in Mediterranean diet planning.',
        ]);

        // Contributor is NOT logged in automatically; status is pending
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'chef@example.com',
            'role' => 'contributor',
            'status' => 'pending',
            'specialty' => 'Professional Executive Chef',
        ]);
        $this->assertDatabaseHas('access_requests', [
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('login', ['portal' => 'contributor']));
    }
}
