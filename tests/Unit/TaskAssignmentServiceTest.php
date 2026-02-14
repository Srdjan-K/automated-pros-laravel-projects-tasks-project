<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\TaskAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TaskAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_validate_assignee_returns_user(): void
    {
        $user = User::factory()->create();
        $service = new TaskAssignmentService();

        $result = $service->validateAssignee($user->id);

        $this->assertSame($user->id, $result->id);
    }

    public function test_validate_assignee_throws_when_missing(): void
    {
        $service = new TaskAssignmentService();

        $this->expectException(ValidationException::class);

        $service->validateAssignee(999999);
    }
}
