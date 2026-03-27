<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Assessment;
use App\Models\Announcement;
use App\Models\AssessmentSubmission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data (optional - be careful in production!)
        // AssessmentSubmission::truncate();
        // Assessment::truncate();
        // Announcement::truncate();
        // Course::truncate();
        // User::truncate();

        // Create admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'approved_at' => now(),
                'email_verified_at' => now(),
            ]
        );

        // Create teacher
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@school.com'],
            [
                'name' => 'John Teacher',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'is_active' => true,
                'approved_at' => now(),
                'email_verified_at' => now(),
            ]
        );

        // Create student
        $student = User::firstOrCreate(
            ['email' => 'student@school.com'],
            [
                'name' => 'Jane Student',
                'password' => Hash::make('password'),
                'role' => 'student',
                'student_id' => 'STU2024001',
                'is_active' => true,
                'approved_at' => now(),
                'email_verified_at' => now(),
                'phone' => '123-456-7890',
                'address' => '123 Student St, City',
                'date_of_birth' => '2000-01-01',
            ]
        );

        // Create course
        $course = Course::firstOrCreate(
            ['code' => 'CS101'],
            [
                'name' => 'Introduction to Programming',
                'description' => 'Learn the basics of programming using Python',
                'credits' => 3,
                'teacher_id' => $teacher->id,
                'semester' => '1st',
                'academic_year' => '2024-2025',
                'status' => 'active',
                'start_date' => now(),
                'end_date' => now()->addMonths(4),
                'max_students' => 30,
                'schedule' => json_encode(['Monday' => '10:00-12:00', 'Wednesday' => '10:00-12:00']),
                'room' => 'Room 101',
            ]
        );

        // Enroll student in course (if not already enrolled)
        if (!$course->students()->where('student_id', $student->id)->exists()) {
            $course->students()->attach($student->id, [
                'status' => 'enrolled',
                'enrolled_at' => now(),
            ]);
        }

        // Create assessment
        $assessment = Assessment::firstOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Quiz 1: Python Basics',
            ],
            [
                'description' => 'Basic programming concepts in Python',
                'type' => 'quiz',
                'total_marks' => 100,
                'passing_marks' => 60,
                'weight' => 10,
                'start_date' => now(),
                'end_date' => now()->addDays(7),
                'duration_minutes' => 60,
                'instructions' => 'Answer all questions. Each question carries equal marks.',
                'status' => 'published',
            ]
        );

        // Create announcement
        Announcement::firstOrCreate(
            [
                'title' => 'Welcome to the new semester!',
                'author_id' => $teacher->id,
            ],
            [
                'content' => 'We hope you have a great semester ahead. Please check your course schedules regularly.',
                'target_audience' => 'all',
                'priority' => 'normal',
                'published_at' => now(),
            ]
        );

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Email: admin@school.com');
        $this->command->info('Teacher Email: teacher@school.com');
        $this->command->info('Student Email: student@school.com');
        $this->command->info('Password for all: password');
    }
}