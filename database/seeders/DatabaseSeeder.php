<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default testing account
        $testUser = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $project = Project::factory()->create([
                'user_id' => $testUser->id,
                'title' => "Project {$i}: " . fake()->words(3, true),
            ]);

            $taskCount = rand(8, 12);
            Task::factory()->count($taskCount)->create([
                'project_id' => $project->id,
            ]);
        }

        // Additional dummy accounts to test permission checks and isolation
        User::factory()->count(3)->create()->each(function (User $user) {
            $projects = Project::factory()->count(rand(2, 4))->create([
                'user_id' => $user->id,
            ]);

            foreach ($projects as $project) {
                Task::factory()->count(rand(4, 7))->create([
                    'project_id' => $project->id,
                ]);
            }
        });
    }
}
