<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admins = User::factory()->count(3)->admin()->create();
        $managers = User::factory()->count(3)->manager()->create();
        $users = User::factory()->count(5)->regularUser()->create();

        $projects = Project::factory()
            ->count(5)
            ->make()
            ->each(function (Project $project) use ($admins) {
                $project->created_by = $admins->random()->id;
                $project->save();
            });

        $assignees = $managers->concat($users);

        $tasks = Task::factory()
            ->count(10)
            ->make()
            ->each(function (Task $task) use ($projects, $assignees) {
                $task->project_id = $projects->random()->id;
                $task->assigned_to = $assignees->random()->id;
                $task->save();
            });

        $commenters = $admins->concat($assignees);

        Comment::factory()
            ->count(10)
            ->make()
            ->each(function (Comment $comment) use ($tasks, $commenters) {
                $comment->task_id = $tasks->random()->id;
                $comment->user_id = $commenters->random()->id;
                $comment->save();
            });
    }
}
