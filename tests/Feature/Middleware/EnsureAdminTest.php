<?php

namespace Tests\Feature\Middleware;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnsureAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that non-authenticated users cannot access admin routes
     */
    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.profiles.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that editor users cannot access admin-only routes
     */
    public function test_editor_user_cannot_access_admin_routes(): void
    {
        $editor = User::factory()->create(['profile_type' => 'editor']);

        $response = $this->actingAs($editor)->get(route('admin.profiles.index'));
        $response->assertStatus(403);
    }

    /**
     * Test that admin users can access admin routes
     */
    public function test_admin_user_can_access_admin_routes(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.profiles.index'));
        $response->assertStatus(200);
    }

    /**
     * Test that user with invalid profile_type is denied access
     */
    public function test_user_with_invalid_profile_type_is_denied(): void
    {
        $user = User::factory()->create(['profile_type' => 'invalid']);

        $response = $this->actingAs($user)->get(route('admin.profiles.index'));
        $response->assertStatus(403);
    }
}
