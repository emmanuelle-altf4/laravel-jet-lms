<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of announcements.
     */
    public function index(Request $request)
    {
        $teacher = Auth::user();
        
        $query = Announcement::where('author_id', $teacher->id)
            ->with('course');
        
        // Apply filters
        if ($request->filled('status')) {
            if ($request->status == 'published') {
                $query->whereNotNull('published_at');
            } elseif ($request->status == 'draft') {
                $query->whereNull('published_at');
            }
        }
        
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        $announcements = $query->latest()->paginate(10);
        
        // Get statistics
        $stats = [
            'total' => Announcement::where('author_id', $teacher->id)->count(),
            'published' => Announcement::where('author_id', $teacher->id)->whereNotNull('published_at')->count(),
            'drafts' => Announcement::where('author_id', $teacher->id)->whereNull('published_at')->count(),
            'urgent' => Announcement::where('author_id', $teacher->id)->where('priority', 'urgent')->count(),
        ];
        
        // Get courses for filter
        $courses = $teacher->teachingCourses()->get();
        
        return view('teacher.announcements.index', compact('announcements', 'stats', 'courses'));
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create()
    {
        $courses = Auth::user()->teachingCourses()->where('status', 'active')->get();
        return view('teacher.announcements.create', compact('courses'));
    }

    /**
     * Store a newly created announcement.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_audience' => 'required|in:all,students,teachers,specific_course',
            'course_id' => 'required_if:target_audience,specific_course|nullable|exists:courses,id',
            'priority' => 'required|in:low,normal,high,urgent',
        ]);

        // Verify course belongs to teacher if specified
        if ($request->course_id) {
            Course::where('id', $request->course_id)
                ->where('teacher_id', Auth::id())
                ->firstOrFail();
        }

        $data = [
            'title' => $request->title,
            'content' => $request->content,
            'author_id' => Auth::id(),
            'target_audience' => $request->target_audience,
            'course_id' => $request->course_id,
            'priority' => $request->priority,
        ];

        // Determine if publishing now or saving as draft
        if ($request->action === 'publish') {
            $data['published_at'] = now();
            $message = 'Announcement published successfully.';
        } else {
            $message = 'Announcement saved as draft.';
        }

        $announcement = Announcement::create($data);

        return redirect()->route('teacher.announcements.show', $announcement)
            ->with('success', $message);
    }

    /**
     * Display the specified announcement.
     */
    public function show($id)
    {
        $announcement = Announcement::where('author_id', Auth::id())
            ->with('course')
            ->findOrFail($id);

        return view('teacher.announcements.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified announcement.
     */
    public function edit($id)
    {
        $announcement = Announcement::where('author_id', Auth::id())->findOrFail($id);
        $courses = Auth::user()->teachingCourses()->where('status', 'active')->get();
        
        return view('teacher.announcements.edit', compact('announcement', 'courses'));
    }

    /**
     * Update the specified announcement.
     */
    public function update(Request $request, $id)
    {
        $announcement = Announcement::where('author_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_audience' => 'required|in:all,students,teachers,specific_course',
            'course_id' => 'required_if:target_audience,specific_course|nullable|exists:courses,id',
            'priority' => 'required|in:low,normal,high,urgent',
        ]);

        // Verify course belongs to teacher if specified
        if ($request->course_id) {
            Course::where('id', $request->course_id)
                ->where('teacher_id', Auth::id())
                ->firstOrFail();
        }

        $data = [
            'title' => $request->title,
            'content' => $request->content,
            'target_audience' => $request->target_audience,
            'course_id' => $request->course_id,
            'priority' => $request->priority,
        ];

        // If publishing from draft
        if ($request->action === 'publish' && !$announcement->published_at) {
            $data['published_at'] = now();
            $message = 'Announcement published successfully.';
        } else {
            $message = 'Announcement updated successfully.';
        }

        $announcement->update($data);

        return redirect()->route('teacher.announcements.show', $announcement)
            ->with('success', $message);
    }

    /**
     * Publish the announcement.
     */
    public function publish($id)
    {
        $announcement = Announcement::where('author_id', Auth::id())->findOrFail($id);
        
        $announcement->update([
            'published_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Announcement published successfully.');
    }

    /**
     * Remove the specified announcement.
     */
    public function destroy($id)
    {
        $announcement = Announcement::where('author_id', Auth::id())->findOrFail($id);
        $announcement->delete();

        return redirect()->route('teacher.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }
}