<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\ModuleContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    /**
     * Display a listing of modules across courses.
     */
    public function index(Request $request)
    {
        $teacher = Auth::user();
        $courses = $teacher->teachingCourses()->get();
        
        $query = Module::whereIn('course_id', $courses->pluck('id'))
            ->with('course')
            ->withCount('contents');
        
        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $modules = $query->orderBy('course_id')->orderBy('order')->paginate(10);
        
        $stats = [
            'total' => Module::whereIn('course_id', $courses->pluck('id'))->count(),
            'published' => Module::whereIn('course_id', $courses->pluck('id'))->where('status', 'published')->count(),
            'drafts' => Module::whereIn('course_id', $courses->pluck('id'))->where('status', 'draft')->count(),
            'total_contents' => ModuleContent::whereIn('module_id', 
                Module::whereIn('course_id', $courses->pluck('id'))->pluck('id')
            )->count(),
        ];
        
        return view('teacher.modules.index', compact('modules', 'courses', 'stats'));
    }

    /**
     * Show modules for a specific course.
     */
    public function courseModules($courseId)
    {
        $course = Course::where('id', $courseId)
            ->where('teacher_id', Auth::id())
            ->firstOrFail();
        
        $modules = $course->modules()->withCount('contents')->orderBy('order')->get();
        
        return view('teacher.modules.course', compact('course', 'modules'));
    }

    /**
     * Show form to create a new module.
     */
    public function create(Request $request)
    {
        $teacher = Auth::user();
        $courses = $teacher->teachingCourses()->get();
        $selectedCourse = null;
        
        if ($request->filled('course_id')) {
            $selectedCourse = $courses->find($request->course_id);
        }
        
        return view('teacher.modules.create', compact('courses', 'selectedCourse'));
    }

    /**
     * Store a newly created module.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
        ]);
        
        // Verify course belongs to teacher
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', Auth::id())
            ->firstOrFail();
        
        // Get the next order number
        $nextOrder = Module::where('course_id', $course->id)->max('order') + 1;
        
        $module = Module::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $course->id,
            'order' => $nextOrder,
            'status' => $request->status ?? 'draft',
        ]);
        
        $message = $module->status === 'published' 
            ? 'Module published successfully!' 
            : 'Module saved as draft.';
        
        return redirect()->route('teacher.modules.show', $module)
            ->with('success', $message);
    }

    /**
     * Display a specific module with its contents.
     */
    public function show($id)
    {
        $module = Module::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->with(['course', 'contents'])
            ->findOrFail($id);
        
        return view('teacher.modules.show', compact('module'));
    }

    /**
     * Show form to edit a module.
     */
    public function edit($id)
    {
        $module = Module::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($id);
        
        $courses = Auth::user()->teachingCourses()->get();
        
        return view('teacher.modules.edit', compact('module', 'courses'));
    }

    /**
     * Update a module.
     */
    public function update(Request $request, $id)
    {
        $module = Module::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'status' => 'required|in:draft,published',
        ]);
        
        // If course changed, update order
        if ($module->course_id != $request->course_id) {
            $maxOrder = Module::where('course_id', $request->course_id)->max('order') + 1;
            $module->order = $maxOrder;
        }
        
        $module->update($request->all());
        
        return redirect()->route('teacher.modules.show', $module)
            ->with('success', 'Module updated successfully!');
    }

    /**
     * Add content to a module.
     */
    public function addContent(Request $request, $moduleId)
    {
        $module = Module::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($moduleId);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,pdf,text,quiz,assignment,link',
            'content' => 'nullable|string',
            'url' => 'nullable|url|required_if:type,link',
            'file' => 'nullable|file|mimes:pdf,mp4,mov,avi|max:102400',
            'duration_minutes' => 'nullable|integer|min:1',
            'is_free' => 'nullable|boolean',
        ]);
        
        $data = [
            'module_id' => $module->id,
            'title' => $request->title,
            'type' => $request->type,
            'order' => $module->contents()->max('order') + 1,
            'duration_minutes' => $request->duration_minutes,
            'is_free' => $request->has('is_free'),
            'status' => 'published',
        ];
        
        // Handle different content types
        if ($request->type === 'text') {
            $data['content'] = $request->content;
        } elseif ($request->type === 'link') {
            $data['url'] = $request->url;
        } elseif ($request->hasFile('file')) {
            $path = $request->file('file')->store('module-contents', 'public');
            $data['file_path'] = $path;
        }
        
        ModuleContent::create($data);
        
        return redirect()->back()->with('success', 'Content added successfully!');
    }

    /**
     * Update content order (drag and drop).
     */
    public function reorderContent(Request $request, $moduleId)
    {
        $module = Module::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($moduleId);
        
        $request->validate([
            'contents' => 'required|array',
            'contents.*.id' => 'required|exists:module_contents,id',
            'contents.*.order' => 'required|integer|min:0',
        ]);
        
        foreach ($request->contents as $item) {
            ModuleContent::where('id', $item['id'])
                ->where('module_id', $module->id)
                ->update(['order' => $item['order']]);
        }
        
        return response()->json(['success' => true]);
    }

    /**
     * Delete a module.
     */
    public function destroy($id)
    {
        $module = Module::whereIn('course_id', 
                Auth::user()->teachingCourses()->pluck('id')
            )
            ->findOrFail($id);
        
        // Delete associated files
        foreach ($module->contents as $content) {
            if ($content->file_path) {
                Storage::disk('public')->delete($content->file_path);
            }
        }
        
        $module->delete();
        
        return redirect()->route('teacher.modules.index')
            ->with('success', 'Module deleted successfully!');
    }

    /**
     * Delete a specific content item.
     */
    public function destroyContent($contentId)
    {
        $content = ModuleContent::whereHas('module', function($q) {
                $q->whereIn('course_id', Auth::user()->teachingCourses()->pluck('id'));
            })
            ->findOrFail($contentId);
        
        if ($content->file_path) {
            Storage::disk('public')->delete($content->file_path);
        }
        
        $content->delete();
        
        return redirect()->back()->with('success', 'Content deleted successfully!');
    }
}