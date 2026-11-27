<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_view_projects_list_and_are_redirected_to_login(): void
    {
        $response = $this->get('/projects');
        $response->assertRedirect('/login');
    }

    public function test_user_can_view_own_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get("/projects/{$project->id}");
        $response->assertOk();
    }

    public function test_user_cannot_view_another_users_project_and_receives_403_forbidden(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $projectB = Project::factory()->create(['user_id' => $userB->id]);

        $response = $this->actingAs($userA)->get("/projects/{$projectB->id}");
        $response->assertForbidden();
    }

    public function test_user_cannot_update_another_users_project(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $projectB = Project::factory()->create(['user_id' => $userB->id]);

        $response = $this->actingAs($userA)->put("/projects/{$projectB->id}", [
            'title' => 'Updated Project Title',
            'status' => 'active',
        ]);
        $response->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_project(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $projectB = Project::factory()->create(['user_id' => $userB->id]);

        $response = $this->actingAs($userA)->delete("/projects/{$projectB->id}");
        $response->assertForbidden();

        $this->assertDatabaseHas('projects', ['id' => $projectB->id]);
    }
}
