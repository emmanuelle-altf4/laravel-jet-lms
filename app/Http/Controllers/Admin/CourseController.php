<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of all courses grouped by teacher.
     */
    public function index(Request $request)
    {
        // Get all teachers with their courses and student counts
        $teachers = User::teachers()
            ->with(['teachingCourses' => function($query) {
                $query->withCount('students');
            }])
            ->withCount('teachingCourses as total_courses')
            ->get()
            ->filter(function($teacher) {
                // Only show teachers that have courses
                return $teacher->teachingCourses->count() > 0;
            });

        // Get statistics
        $stats = [
            'total_courses' => Course::count(),
            'active_courses' => Course::where('status', 'active')->count(),
            'total_teachers_with_courses' => $teachers->count(),
            'total_students_enrolled' => \DB::table('course_student')->count(),
        ];

        return view('admin.courses.index', compact('teachers', 'stats'));
    }

    /**
     * Display courses for a specific teacher.
     */
    public function teacherCourses($teacherId)
    {
        $teacher = User::teachers()->findOrFail($teacherId);
        
        $courses = $teacher->teachingCourses()
            ->withCount('students')
            ->with('assessments')
            ->paginate(10);

        return view('admin.courses.teacher', compact('teacher', 'courses'));
    }

    /**
     * Display the specified course details.
     */
    public function show($id)
    {
        $course = Course::with(['teacher', 'students', 'assessments'])
            ->withCount('students')
            ->findOrFail($id);

        return view('admin.courses.show', compact('course'));
    }
}