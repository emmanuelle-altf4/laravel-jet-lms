<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Assessment;
use App\Models\Announcement;
use App\Models\AssessmentSubmission;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard();
        } else {
            return $this->studentDashboard();
        }
    }

    private function adminDashboard()
    {
        $teachers = User::teachers()->get();
        
        $stats = [
            'total_teachers' => $teachers->count(),
            'active_teachers' => $teachers->where('is_active', true)->whereNotNull('approved_at')->count(),
            'pending_teachers' => $teachers->whereNull('approved_at')->count(),
            'inactive_teachers' => $teachers->where('is_active', false)->whereNotNull('approved_at')->count(),
            'total_courses' => Course::count(),
        ];

        $teachers = User::teachers()
            ->withCount('teachingCourses as teaching_courses_count')
            ->when(request('search'), function($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(request('status') && request('status') !== 'all', function($query) {
                $status = request('status');
                if ($status === 'active') {
                    return $query->where('is_active', true)->whereNotNull('approved_at');
                } elseif ($status === 'inactive') {
                    return $query->where('is_active', false)->whereNotNull('approved_at');
                } elseif ($status === 'pending') {
                    return $query->whereNull('approved_at');
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.admin', compact('stats', 'teachers'));
    }

    private function teacherDashboard()
    {
        $teacher = auth()->user();
        
        // Get teacher's courses with counts
        $courses = $teacher->teachingCourses()
            ->withCount(['students', 'assessments'])
            ->get();
        
        // Calculate statistics
        $stats = [
            'total_courses' => $courses->count(),
            'active_courses' => $courses->where('status', 'active')->count(),
            'total_students' => $courses->sum('students_count'),
            'total_assessments' => $courses->sum('assessments_count'),
            'upcoming_assessments' => Assessment::whereIn('course_id', $courses->pluck('id'))
                ->where('start_date', '>', now())
                ->count(),
            'pending_grading' => AssessmentSubmission::whereIn('assessment_id', 
                Assessment::whereIn('course_id', $courses->pluck('id'))->pluck('id')
            )->whereNull('marks_obtained')->count(),
        ];

        // Get recent courses
        $recentCourses = $teacher->teachingCourses()
            ->withCount(['students', 'assessments'])
            ->latest()
            ->take(6)
            ->get();

        // Get pending grading submissions
        $pendingGrading = AssessmentSubmission::whereIn('assessment_id',
                Assessment::whereIn('course_id', $courses->pluck('id'))->pluck('id')
            )
            ->whereNull('marks_obtained')
            ->with(['assessment', 'student', 'assessment.course'])
            ->latest('submitted_at')
            ->take(5)
            ->get();

        // Get recent announcements
        $recentAnnouncements = Announcement::where('author_id', $teacher->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        // Prepare data array for the view
        $data = [
            'stats' => $stats,
            'recentCourses' => $recentCourses,
            'pendingGrading' => $pendingGrading,
            'recentAnnouncements' => $recentAnnouncements,
        ];

        return view('dashboard.teacher', compact('data'));
    }

    private function studentDashboard()
    {
        $student = auth()->user();
        
        $enrolledCourses = $student->enrolledCourses()
            ->with('teacher')
            ->get();
        
        $courseIds = $enrolledCourses->pluck('id');
        
        $upcomingAssessments = Assessment::whereIn('course_id', $courseIds)
            ->where('start_date', '>', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();
        
        $pendingAssessments = Assessment::whereIn('course_id', $courseIds)
            ->where('status', 'published')
            ->where('end_date', '>', now())
            ->whereDoesntHave('submissions', function($q) use ($student) {
                $q->where('student_id', $student->id);
            })
            ->count();
        
        $recentAnnouncements = Announcement::published()
            ->forUser($student)
            ->latest()
            ->take(5)
            ->get();
        
        $recentGrades = AssessmentSubmission::where('student_id', $student->id)
            ->whereNotNull('marks_obtained')
            ->with(['assessment.course'])
            ->latest('graded_at')
            ->take(5)
            ->get();
        
        $data = [
            'enrolled_courses' => $enrolledCourses,
            'upcoming_assessments' => $upcomingAssessments,
            'pending_assessments' => $pendingAssessments,
            'recent_announcements' => $recentAnnouncements,
            'recent_grades' => $recentGrades,
        ];

        return view('dashboard.student', compact('data'));
    }
}

// View composer for teacher layout
if (!app()->runningInConsole()) {
    View::composer('layouts.teacher', function ($view) {
        if (auth()->check() && auth()->user()->isTeacher()) {
            try {
                $unreadCount = Message::where('receiver_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
                $view->with('unreadMessageCount', $unreadCount);
            } catch (\Exception $e) {
                $view->with('unreadMessageCount', 0);
            }
        }
    });
}