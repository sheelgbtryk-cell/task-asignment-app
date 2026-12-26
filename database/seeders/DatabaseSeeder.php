<?php

namespace Database\Seeders;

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
        // Default admin account — change the password after first login!
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'gender' => 'other',
            'date_of_birth' => '1990-01-01',
            'email_verified_at' => now(),
        ]);

        // Demo regular users
        $users = collect([
            [
                'name' => 'Ahmed Khan',
                'email' => 'ahmed@example.com',
                'gender' => 'male',
                'date_of_birth' => '1998-05-12',
            ],
            [
                'name' => 'Fatima Noor',
                'email' => 'fatima@example.com',
                'gender' => 'female',
                'date_of_birth' => '2000-09-03',
            ],
            [
                'name' => 'Ali Raza',
                'email' => 'ali@example.com',
                'gender' => 'male',
                'date_of_birth' => '1999-11-27',
            ],
        ])->map(fn (array $attrs) => User::create(array_merge($attrs, [
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ])));

        // Sample tasks assigned to the demo users
        $sampleTasks = [
            [
                'title' => 'Design login page',
                'description' => 'Create a responsive login page design with validation messages.',
                'assigned_to' => $users[0]->id,
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => now()->addDays(3)->toDateString(),
            ],
            [
                'title' => 'Write project report',
                'description' => 'Prepare the semester project report including screenshots and ERD.',
                'assigned_to' => $users[1]->id,
                'status' => 'pending',
                'priority' => 'medium',
                'due_date' => now()->addDays(7)->toDateString(),
            ],
            [
                'title' => 'Fix billing module bug',
                'description' => 'Tax calculation is wrong for discounted items. Reproduce and fix.',
                'assigned_to' => $users[2]->id,
                'status' => 'completed',
                'priority' => 'high',
                'due_date' => now()->subDays(2)->toDateString(),
            ],
            [
                'title' => 'Update user documentation',
                'description' => 'Add setup instructions and screenshots to the README.',
                'assigned_to' => $users[0]->id,
                'status' => 'pending',
                'priority' => 'low',
                'due_date' => now()->subDays(1)->toDateString(), // overdue on purpose
            ],
            [
                'title' => 'Review database schema',
                'description' => 'Normalize tables and add indexes for frequently queried columns.',
                'assigned_to' => $users[1]->id,
                'status' => 'in_progress',
                'priority' => 'medium',
                'due_date' => now()->addDays(5)->toDateString(),
            ],
        ];

        foreach ($sampleTasks as $task) {
            Task::create($task);
        }
    }
}
