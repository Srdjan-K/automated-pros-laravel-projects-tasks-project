<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kreiraj test korisnike sa poznatim kredencijama za testiranje
        $testAdmin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'phone' => '+381641234567',
            'role' => 'admin',
        ]);

        $testManager = User::create([
            'name' => 'Test Manager',
            'email' => 'manager@test.com',
            'password' => Hash::make('password123'),
            'phone' => '+381641234568',
            'role' => 'manager',
        ]);

        $testUser = User::create([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
            'phone' => '+381641234569',
            'role' => 'user',
        ]);

        // Kreiraj random korisnike sa Faker-om
        $admins = User::factory()->count(3)->admin()->create();
        $managers = User::factory()->count(3)->manager()->create();
        $users = User::factory()->count(5)->regularUser()->create();

        // Kombinuj test i random admins za projekte
        $allAdmins = collect([$testAdmin])->concat($admins);
        $allManagers = collect([$testManager])->concat($managers);
        $allUsers = collect([$testUser])->concat($users);

        $projects = Project::factory()
            ->count(5)
            ->make()
            ->each(function (Project $project) use ($allAdmins) {
                $project->created_by = $allAdmins->random()->id;
                $project->save();
            });

        $assignees = $allManagers->concat($allUsers);

        $tasks = Task::factory()
            ->count(10)
            ->make()
            ->each(function (Task $task) use ($projects, $assignees) {
                $task->project_id = $projects->random()->id;
                $task->assigned_to = $assignees->random()->id;
                $task->save();
            });

        $commenters = $allAdmins->concat($assignees);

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
