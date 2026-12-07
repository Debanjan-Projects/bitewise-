<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeekerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect('/login');
    }

    public function test_seeker_can_view_seeker_dashboard(): void
    {
        $seeker = User::factory()->create([
            'name' => 'Alex Taylor',
            'email' => 'alex@example.com',
            'role' => 'seeker',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($seeker)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Alex Taylor');
        $response->assertSee('Explore Culinary Recipes');
        $response->assertSee('Explore Diet Protocols');
        $response->assertSee('BiteWise');
    }

    public function test_admin_is_redirected_from_seeker_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_contributor_is_redirected_from_seeker_dashboard(): void
    {
        $contributor = User::factory()->create([
            'role' => 'contributor',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($contributor)->get(route('dashboard'));

        $response->assertRedirect(route('contributor.dashboard'));
    }
}
