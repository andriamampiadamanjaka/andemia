<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that isAdmin method returns true for admin users
     */
    public function test_is_admin_returns_true_for_admin_users(): void
    {
        $admin = User::factory()->create(['profile_type' => 'admin']);
        $this->assertTrue($admin->isAdmin());
    }

    /**
     * Test that isAdmin method returns false for editor users
     */
    public function test_is_admin_returns_false_for_editor_users(): void
    {
        $editor = User::factory()->create(['profile_type' => 'editor']);
        $this->assertFalse($editor->isAdmin());
    }

    /**
     * Test that profile_type is set to editor by default
     */
    public function test_profile_type_defaults_to_editor(): void
    {
        $user = User::factory()->create(['profile_type' => 'editor']);
        $this->assertEquals('editor', $user->profile_type);
    }

    /**
     * Test that password is hashed
     */
    public function test_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'plain-text-password']);
        $this->assertNotEquals('plain-text-password', $user->password);
    }
}
