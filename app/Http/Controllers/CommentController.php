<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(int $task_id)
    {
        $task = Task::find($task_id);

        if (!$task) {
            return $this->errorResponse('Task not found.', 404);
        }

        $comments = Comment::with('user')
            ->where('task_id', $task_id)
            ->latest()
            ->get();

        return $this->successResponse($comments, 'Comments retrieved.');
    }

    public function store(Request $request, int $task_id)
    {
        $task = Task::find($task_id);

        if (!$task) {
            return $this->errorResponse('Task not found.', 404);
        }

        $user = $request->user();
        $isAdminOrManager = $user->isAdmin() || $user->isManager();
        $isAssignee = $task->assigned_to === $user->id;

        if (!$isAdminOrManager && !$isAssignee) {
            return $this->errorResponse('Forbidden.', 403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = Comment::create([
            'body' => $validated['body'],
            'task_id' => $task_id,
            'user_id' => $user->id,
        ]);

        return $this->successResponse($comment, 'Comment added.', 201);
    }
}
