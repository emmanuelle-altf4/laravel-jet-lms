<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assessment;
use App\Models\AssessmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Display all pending grades with filters.
     */
    public function index(Request $request)
    {
        $teacher = Auth::user();
        $courseIds = $teacher->teachingCourses()->pluck('id');
        $assessmentIds = Assessment::whereIn('course_id', $courseIds)->pluck('id');
        
        // Build query
        $query = AssessmentSubmission::whereIn('assessment_id', $assessmentIds)
            ->with(['assessment.course', 'student']);
        
        // Apply filters
        if ($request->filled('course_id')) {
            $query->whereHas('assessment', function($q) use ($request) {
                $q->where('course_id', $request->course_id);
            });
        }
        
        if ($request->filled('assessment_id')) {
            $query->where('assessment_id', $request->assessment_id);
        }
        
        if ($request->filled('status')) {
            if ($request->status == 'pending') {
                $query->whereNull('marks_obtained');
            } elseif ($request->status == 'graded') {
                $query->whereNotNull('marks_obtained');
            } elseif ($request->status == 'late') {
                $query->where('status', 'late');
            }
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        $pendingSubmissions = $query->latest('submitted_at')->paginate(20);
        
        // Get statistics
        $stats = [
            'total_pending' => AssessmentSubmission::whereIn('assessment_id', $assessmentIds)
                ->whereNull('marks_obtained')->count(),
            'total_graded' => AssessmentSubmission::whereIn('assessment_id', $assessmentIds)
                ->whereNotNull('marks_obtained')->count(),
            'total_submissions' => AssessmentSubmission::whereIn('assessment_id', $assessmentIds)->count(),
            'avg_score' => AssessmentSubmission::whereIn('assessment_id', $assessmentIds)
                ->whereNotNull('marks_obtained')
                ->avg('marks_obtained'),
        ];
        
        // Get courses and assessments for filters
        $courses = $teacher->teachingCourses()->get();
        $assessments = Assessment::whereIn('course_id', $courseIds)->get();
        
        return view('teacher.grades.index', compact('pendingSubmissions', 'stats', 'courses', 'assessments'));
    }

    /**
     * Display grades for a specific course.
     */
    public function courseGrades($courseId)
    {
        $course = Course::where('id', $courseId)
            ->where('teacher_id', Auth::id())
            ->with(['students', 'assessments'])
            ->firstOrFail();

        $submissions = AssessmentSubmission::whereIn('assessment_id', $course->assessments->pluck('id'))
            ->with(['student', 'assessment'])
            ->get()
            ->groupBy('student_id');

        return view('teacher.grades.course', compact('course', 'submissions'));
    }

    /**
     * Display grades for a specific assessment.
     */
    public function assessmentGrades($assessmentId)
    {
        $assessment = Assessment::where('id', $assessmentId)
            ->whereIn('course_id', Auth::user()->teachingCourses()->pluck('id'))
            ->with(['course', 'submissions.student'])
            ->firstOrFail();

        return view('teacher.grades.assessment', compact('assessment'));
    }

    /**
     * Update a grade.
     */
    public function update(Request $request, $submissionId)
    {
        $submission = AssessmentSubmission::with('assessment')
            ->findOrFail($submissionId);

        // Verify assessment belongs to teacher's course
        $course = Course::where('id', $submission->assessment->course_id)
            ->where('teacher_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'marks_obtained' => 'required|integer|min:0|max:' . $submission->assessment->total_marks,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'marks_obtained' => $request->marks_obtained,
            'feedback' => $request->feedback,
            'graded_at' => now(),
            'status' => 'graded',
        ]);

        return redirect()->back()->with('success', 'Grade updated successfully.');
    }
}