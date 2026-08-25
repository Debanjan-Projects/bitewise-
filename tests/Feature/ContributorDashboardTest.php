<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContributorDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('contributor.dashboard'));

        $response->assertRedirect('/login');
    }

    public function test_approved_contributor_can_view_contributor_dashboard(): void
    {
        $contributor = User::factory()->create([
            'role' => 'contributor',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($contributor)->get(route('contributor.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Contributor Studio');
    }

    public function test_pending_contributor_cannot_access_contributor_dashboard(): void
    {
        $contributor = User::factory()->create([
            'role' => 'contributor',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($contributor)->get(route('contributor.dashboard'));

        $response->assertRedirect(route('login', ['portal' => 'contributor']));
        $response->assertSessionHas('status_info');
    }

    public function test_seeker_is_redirected_from_contributor_dashboard(): void
    {
        $seeker = User::factory()->create([
            'role' => 'seeker',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($seeker)->get(route('contributor.dashboard'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_contributor_accessing_dashboard_is_redirected_to_contributor_dashboard(): void
    {
        $contributor = User::factory()->create([
            'role' => 'contributor',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($contributor)->get(route('dashboard'));

        $response->assertRedirect(route('contributor.dashboard'));
    }
}
