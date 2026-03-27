<?php
// database/seeders/SchoolSystemSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Assessment;
use App\Models\Announcement;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SchoolSystemSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('PRAGMA foreign_keys=OFF');

        // Clear existing data
        DB::table('announcements')->delete();
        DB::table('assessment_submissions')->delete();
        DB::table('assessments')->delete();
        DB::table('course_student')->delete();
        DB::table('courses')->delete();
        DB::table('users')->delete();

        // Re-enable foreign key checks
        DB::statement('PRAGMA foreign_keys=ON');

        // Create admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'approved_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Create teacher
        $teacher = User::create([
            'name' => 'John Teacher',
            'email' => 'teacher@school.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'is_active' => true,
            'approved_at' => now(),
            'email_verified_at' => now(),
        ]);

        // Create student
        $student = User::create([
            'name' => 'Jane Student',
            'email' => 'student@school.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'STU2024001', // This is the student identifier, not the foreign key
            'is_active' => true,
            'approved_at' => now(),
            'email_verified_at' => now(),
            'phone' => '123-456-7890',
            'address' => '123 Student St, City',
            'date_of_birth' => '2000-01-01',
        ]);

        // Create course
        $course = Course::create([
            'code' => 'CS101',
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
        ]);

        // Enroll student in course - using the new column name 'user_id'
        DB::table('course_student')->insert([
            'course_id' => $course->id,
            'user_id' => $student->id, // Changed from 'student_id' to 'user_id'
            'status' => 'enrolled',
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create assessment
        $assessment = Assessment::create([
            'course_id' => $course->id,
            'title' => 'Quiz 1: Python Basics',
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
        ]);

        // Create announcement
        Announcement::create([
            'title' => 'Welcome to the new semester!',
            'content' => 'We hope you have a great semester ahead. Please check your course schedules regularly.',
            'author_id' => $teacher->id,
            'target_audience' => 'all',
            'priority' => 'normal',
            'published_at' => now(),
        ]);

        $this->command->info('School System Database Seeded Successfully!');
        $this->command->info('==========================================');
        $this->command->info('Admin Email: admin@school.com');
        $this->command->info('Teacher Email: teacher@school.com');
        $this->command->info('Student Email: student@school.com');
        $this->command->info('Password for all accounts: password');
        $this->command->info('==========================================');
    }
}