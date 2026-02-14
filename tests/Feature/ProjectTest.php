<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_project(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/projects', [
            'title' => 'Project Alpha',
            'description' => 'Test project',
            'start_date' => '2026-02-01',
            'end_date' => '2026-03-01',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('projects', [
            'title' => 'Project Alpha',
            'created_by' => $admin->id,
        ]);
    }
}
