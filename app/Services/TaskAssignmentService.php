<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class TaskAssignmentService
{
    public function validateAssignee(int $userId): User
    {
        $user = User::find($userId);

        if (!$user) {
            throw ValidationException::withMessages([
                'assigned_to' => ['Assignee not found.'],
            ]);
        }

        return $user;
    }
}
