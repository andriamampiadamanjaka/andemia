<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that unauthenticated users cannot access profiles
     */
    public function test_unauthenticated_user_cannot_access_profiles(): void
    {
        $response = $this->get(route('admin.profiles.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that non-admin users cannot access profiles
     */
    public function test_non_admin_user_cannot_access_profiles(): void
    {
        $user = User::factory()->create(['profile_type' => 'editor']);

        $response = $this->actingAs($user)->get(route('admin.profiles.index'));
        $response->assertStatus(403);
    }

    /**
     * Test that admin can view profiles index
     */
    public function test_admin_can_view_profiles_index(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.profiles.index'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Profiles/Index')
            ->has('users')
        );
    }

    /**
     * Test that admin can access create profile form
     */
    public function test_admin_can_access_create_profile_form(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.profiles.create'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Admin/Profiles/Form'));
    }

    /**
     * Test that admin can create a new profile
     */
    public function test_admin_can_create_new_profile(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.profiles.store'), [
            'name' => 'New Editor',
            'email' => 'editor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'profile_type' => 'editor',
        ]);

        $response->assertRedirect(route('admin.profiles.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'New Editor',
            'email' => 'editor@example.com',
            'profile_type' => 'editor',
        ]);
    }

    /**
     * Test that admin cannot create profile with duplicate email
     */
    public function test_cannot_create_profile_with_duplicate_email(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->actingAs($admin)->post(route('admin.profiles.store'), [
            'name' => 'New User',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'profile_type' => 'editor',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test that admin can edit a profile
     */
    public function test_admin_can_edit_profile(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);
        $user = User::factory()->create(['profile_type' => 'editor']);

        $response = $this->actingAs($admin)->get(route('admin.profiles.edit', $user));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Profiles/Form')
            ->where('user.email', $user->email)
        );
    }

    /**
     * Test that admin can update a profile
     */
    public function test_admin_can_update_profile(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);
        $user = User::factory()->create(['profile_type' => 'editor']);

        $response = $this->actingAs($admin)->patch(route('admin.profiles.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'profile_type' => 'admin',
        ]);

        $response->assertRedirect(route('admin.profiles.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'profile_type' => 'admin',
        ]);
    }

    /**
     * Test that admin can delete a profile
     */
    public function test_admin_can_delete_profile(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);
        $user = User::factory()->create(['profile_type' => 'editor']);

        $response = $this->actingAs($admin)->delete(route('admin.profiles.destroy', $user));
        $response->assertRedirect(route('admin.profiles.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Test that admin cannot delete their own profile
     */
    public function test_admin_cannot_delete_own_profile(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->delete(route('admin.profiles.destroy', $admin));
        $response->assertStatus(403);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    /**
     * Test that password validation requires minimum 8 characters
     */
    public function test_password_must_be_at_least_8_characters(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.profiles.store'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
            'profile_type' => 'editor',
        ]);

        $response->assertSessionHasErrors('password');
    }

    /**
     * Test that profile_type must be admin or editor
     */
    public function test_profile_type_must_be_valid(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.profiles.store'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'profile_type' => 'invalid',
        ]);

        $response->assertSessionHasErrors('profile_type');
    }
}
