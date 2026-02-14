<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignee_can_update_task_status(): void
    {
        $admin = User::factory()->admin()->create();
        $assignee = User::factory()->regularUser()->create();
        $project = Project::factory()->create(['created_by' => $admin->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'status' => 'pending',
        ]);

        Sanctum::actingAs($assignee);

        $response = $this->putJson('/api/tasks/' . $task->id, [
            'status' => 'done',
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'done',
        ]);
    }
}
