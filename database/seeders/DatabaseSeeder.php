<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Exam;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $users = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Jane Doe',
                'email' => 'jane.doe@example.com',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@example.com',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Alice Williams',
                'email' => 'alice.williams@example.com',
                'password' => bcrypt('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        $exams = [
            [
                'name' => 'Livewire Test',
                'exam_datetime' => now()->addDays(7)->setTime(10, 0),
                'description' => 'Comprehensive test covering Livewire fundamentals and advanced topics.',
                'pass_score' => 70,
                'status' => 'active',
            ],
            [
                'name' => 'Laravel Certification',
                'exam_datetime' => now()->addDays(14)->setTime(14, 0),
                'description' => 'Official Laravel certification exam covering all aspects of the framework.',
                'pass_score' => 75,
                'status' => 'active',
            ],
            [
                'name' => 'PHP Advanced Programming',
                'exam_datetime' => now()->addDays(21)->setTime(9, 30),
                'description' => 'Advanced PHP programming techniques, design patterns, and best practices.',
                'pass_score' => 65,
                'status' => 'active',
            ],
            [
                'name' => 'Database Design Fundamentals',
                'exam_datetime' => now()->subDays(5)->setTime(13, 0),
                'description' => 'Exam covering database design principles and SQL optimization.',
                'pass_score' => 60,
                'status' => 'inactive',
            ],
            [
                'name' => 'JavaScript ES6+',
                'exam_datetime' => now()->addDays(30)->setTime(11, 0),
                'description' => 'Modern JavaScript features and async programming.',
                'pass_score' => 70,
                'status' => 'inactive',
            ],
        ];

        foreach ($exams as $examData) {
            Exam::create($examData);
        }
    }
}
