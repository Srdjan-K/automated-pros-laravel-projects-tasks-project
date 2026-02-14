<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Notifications\TaskAssignedNotification;
use App\Services\TaskAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class TaskController extends Controller
{
    public function __construct(private readonly TaskAssignmentService $assignmentService)
    {
    }

    public function index(int $project_id)
    {
        $project = Project::find($project_id);

        if (!$project) {
            return $this->errorResponse('Project not found.', 404);
        }

        $tasks = Task::with('assignee')
            ->where('project_id', $project_id)
            ->filterByStatus(request()->query('status'))
            ->searchByTitle(request()->query('search'))
            ->latest()
            ->get();

        return $this->successResponse($tasks, 'Tasks retrieved.');
    }

    public function show(int $id)
    {
        $task = Task::with(['assignee', 'project', 'comments'])->find($id);

        if (!$task) {
            return $this->errorResponse('Task not found.', 404);
        }

        return $this->successResponse($task, 'Task retrieved.');
    }

    public function store(Request $request, int $project_id)
    {
        $project = Project::find($project_id);

        if (!$project) {
            return $this->errorResponse('Project not found.', 404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pending,in-progress,done'],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['required', 'exists:users,id'],
        ]);

        $this->assignmentService->validateAssignee($validated['assigned_to']);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'pending',
            'due_date' => $validated['due_date'] ?? null,
            'project_id' => $project_id,
            'assigned_to' => $validated['assigned_to'],
        ]);

        Notification::send($task->assignee, new TaskAssignedNotification($task));

        return $this->successResponse($task, 'Task created.', 201);
    }

    public function update(Request $request, int $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found.', 404);
        }

        $user = $request->user();
        $isAdminOrManager = $user->isAdmin() || $user->isManager();
        $isAssignee = $task->assigned_to === $user->id;

        if (!$isAdminOrManager && !$isAssignee) {
            return $this->errorResponse('Forbidden.', 403);
        }

        if ($isAdminOrManager) {
            $validated = $request->validate([
                'title' => ['sometimes', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'status' => ['sometimes', 'in:pending,in-progress,done'],
                'due_date' => ['nullable', 'date'],
                'assigned_to' => ['sometimes', 'exists:users,id'],
            ]);
        } else {
            $validated = $request->validate([
                'description' => ['nullable', 'string'],
                'status' => ['sometimes', 'in:pending,in-progress,done'],
            ]);
        }

        if (array_key_exists('assigned_to', $validated)) {
            $this->assignmentService->validateAssignee($validated['assigned_to']);
            $task->assigned_to = $validated['assigned_to'];
        }
        $task->update($validated);

        if (array_key_exists('assigned_to', $validated)) {
            $task->refresh();
            Notification::send($task->assignee, new TaskAssignedNotification($task));
        }

        return $this->successResponse($task, 'Task updated.');
    }

    public function destroy(int $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found.', 404);
        }

        $task->delete();

        return $this->successResponse(null, 'Task deleted.');
    }
}
