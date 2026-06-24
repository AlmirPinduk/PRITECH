<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_home_page_redirects_to_projects(): void
    {
        $this->get('/')->assertRedirect('/projects');
        $this->get('/projects')->assertOk();
    }

    public function test_project_create_requires_authentication(): void
    {
        $this->get('/projects/create')->assertRedirect('/login');
    }

    public function test_only_project_owner_can_edit_project(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($owner)->get(route('projects.edit', $project))->assertOk();
        $this->actingAs($otherUser)->get(route('projects.edit', $project))->assertForbidden();
    }

    public function test_only_admin_can_manage_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_admin_can_update_user_role_status_and_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'member', 'is_active' => true]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Updated User',
                'email' => 'updated@example.com',
                'role' => 'owner',
                'is_active' => '0',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('owner', $user->role);
        $this->assertFalse($user->is_active);
        $this->assertTrue(Hash::check('new-password-123', $user->password));
    }
}
