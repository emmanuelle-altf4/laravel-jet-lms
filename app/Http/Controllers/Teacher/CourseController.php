<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{

    public function index()
    {
        $teacher = Auth::user();
        
        $courses = $teacher->teachingCourses()
            ->withCount(['students', 'assessments'])
            ->latest()
            ->paginate(10);

        return view('teacher.courses.index', compact('courses'));
    }

 
    public function create()
    {
        return view('teacher.courses.create');
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:courses',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_students' => 'required|integer|min:1',
            'schedule' => 'nullable|array',
            'room' => 'nullable|string',
        ]);

        $course = Course::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'credits' => $request->credits,
            'teacher_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'max_students' => $request->max_students,
            'schedule' => $request->schedule ? json_encode($request->schedule) : null,
            'room' => $request->room,
            'status' => 'active',
            'semester' => $request->semester ?? '1st',
            'academic_year' => $request->academic_year ?? date('Y') . '-' . (date('Y') + 1),
        ]);

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Course created successfully.');
    }

   
    public function show($id)
    {
        $course = Course::where('teacher_id', Auth::id())
            ->with(['students', 'assessments' => function($q) {
                $q->withCount('submissions');
            }])
            ->withCount('students')
            ->findOrFail($id);

        return view('teacher.courses.show', compact('course'));
    }

   
    public function edit($id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);
        return view('teacher.courses.edit', compact('course'));
    }

  
    public function update(Request $request, $id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);

        $request->validate([
            'code' => 'required|string|unique:courses,code,' . $course->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_students' => 'required|integer|min:1',
            'schedule' => 'nullable|array',
            'room' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $course->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'credits' => $request->credits,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'max_students' => $request->max_students,
            'schedule' => $request->schedule ? json_encode($request->schedule) : null,
            'room' => $request->room,
            'status' => $request->status,
        ]);

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }


    public function destroy($id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);
        
        // Check if course has students
        if ($course->students()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete course with enrolled students.');
        }

        $course->delete();

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}