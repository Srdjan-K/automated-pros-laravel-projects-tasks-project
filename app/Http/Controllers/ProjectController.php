<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('creator')->latest()->get();

        return $this->successResponse($projects, 'Projects retrieved.');
    }

    public function show(int $id)
    {
        $project = Project::with(['creator', 'tasks'])->find($id);

        if (!$project) {
            return $this->errorResponse('Project not found.', 404);
        }

        return $this->successResponse($project, 'Project retrieved.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $project = Project::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return $this->successResponse($project, 'Project created.', 201);
    }

    public function update(Request $request, int $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->errorResponse('Project not found.', 404);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $project->update($validated);

        return $this->successResponse($project, 'Project updated.');
    }

    public function destroy(int $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->errorResponse('Project not found.', 404);
        }

        $project->delete();

        return $this->successResponse(null, 'Project deleted.');
    }
}
