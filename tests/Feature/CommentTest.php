<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignee_can_add_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $assignee = User::factory()->regularUser()->create();
        $project = Project::factory()->create(['created_by' => $admin->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        Sanctum::actingAs($assignee);

        $response = $this->postJson('/api/tasks/' . $task->id . '/comments', [
            'body' => 'Looks good',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('comments', [
            'task_id' => $task->id,
            'user_id' => $assignee->id,
            'body' => 'Looks good',
        ]);
    }
}
