<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Course;
use App\Models\AssessmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
  
    public function index()
    {
        $teacher = Auth::user();
        
        $assessments = Assessment::whereIn('course_id', 
                $teacher->teachingCourses()->pluck('id')
            )
            ->with(['course', 'submissions'])
            ->latest()
            ->paginate(10);

        return view('teacher.assessments.index', compact('assessments'));
    }

  
    public function create()
    {
        $courses = Auth::user()->teachingCourses()->where('status', 'active')->get();
        return view('teacher.assessments.create', compact('courses'));
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:quiz,assignment,midterm,final,project',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1|lte:total_marks',
            'weight' => 'required|integer|min:0|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'duration_minutes' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
        ]);

       
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', Auth::id())
            ->firstOrFail();

        $assessment = Assessment::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'total_marks' => $request->total_marks,
            'passing_marks' => $request->passing_marks,
            'weight' => $request->weight,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'duration_minutes' => $request->duration_minutes,
            'instructions' => $request->instructions,
            'status' => 'draft',
        ]);

        return redirect()->route('teacher.assessments.show', $assessment)
            ->with('success', 'Assessment created successfully.');
    }

    public function show($id)
    {
        $assessment = Assessment::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->with(['course', 'submissions.student'])
            ->withCount('submissions')
            ->findOrFail($id);

        return view('teacher.assessments.show', compact('assessment'));
    }

  
    public function edit($id)
    {
        $assessment = Assessment::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($id);
            
        $courses = Auth::user()->teachingCourses()->where('status', 'active')->get();
        
        return view('teacher.assessments.edit', compact('assessment', 'courses'));
    }

  
    public function update(Request $request, $id)
    {
        $assessment = Assessment::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($id);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:quiz,assignment,midterm,final,project',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1|lte:total_marks',
            'weight' => 'required|integer|min:0|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'duration_minutes' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $assessment->update($request->all());

        return redirect()->route('teacher.assessments.show', $assessment)
            ->with('success', 'Assessment updated successfully.');
    }

  
    public function submissions($id)
    {
        $assessment = Assessment::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->with(['submissions.student'])
            ->findOrFail($id);

        return view('teacher.assessments.submissions', compact('assessment'));
    }


    public function grade(Request $request, $submissionId)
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

        return redirect()->back()->with('success', 'Grade submitted successfully.');
    }

  
    public function destroy($id)
    {
        $assessment = Assessment::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($id);

        $assessment->delete();

        return redirect()->route('teacher.assessments.index')
            ->with('success', 'Assessment deleted successfully.');
    }
}