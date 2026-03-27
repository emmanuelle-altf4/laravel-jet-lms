<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display a list of conversations.
     */
    public function index()
    {
        $teacher = Auth::user();
        
        // Get all students from teacher's courses
        $courseIds = $teacher->teachingCourses()->pluck('id');
        $students = User::students()
            ->whereHas('enrolledCourses', function($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })
            ->with(['enrolledCourses' => function($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            }])
            ->get();
        
        // Get recent conversations
        $recentMessages = Message::where('sender_id', $teacher->id)
            ->orWhere('receiver_id', $teacher->id)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->groupBy(function($message) use ($teacher) {
                return $message->sender_id == $teacher->id 
                    ? $message->receiver_id 
                    : $message->sender_id;
            });
        
        // Get unread count for each student
        foreach ($students as $student) {
            $student->unread_count = Message::where('sender_id', $student->id)
                ->where('receiver_id', $teacher->id)
                ->where('is_read', false)
                ->count();
            
            $student->last_message = Message::betweenUsers($teacher->id, $student->id)
                ->latest()
                ->first();
        }
        
        // Total unread messages
        $totalUnread = Message::where('receiver_id', $teacher->id)
            ->where('is_read', false)
            ->count();
        
        return view('teacher.messages.index', compact('students', 'totalUnread', 'recentMessages'));
    }

    /**
     * Show conversation with a specific student.
     */
    public function conversation($studentId)
    {
        $teacher = Auth::user();
        $student = User::students()->findOrFail($studentId);
        
        // Verify student is in teacher's course
        $courseIds = $teacher->teachingCourses()->pluck('id');
        $isEnrolled = $student->enrolledCourses()
            ->whereIn('course_id', $courseIds)
            ->exists();
            
        if (!$isEnrolled) {
            abort(403, 'You can only message students from your courses.');
        }
        
        // Get messages between teacher and student
        $messages = Message::betweenUsers($teacher->id, $student->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at')
            ->get();
        
        // Mark unread messages as read
        Message::where('sender_id', $student->id)
            ->where('receiver_id', $teacher->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        // Get student's courses with this teacher
        $courses = $student->enrolledCourses()
            ->whereIn('course_id', $courseIds)
            ->get();
        
        return view('teacher.messages.conversation', compact('student', 'messages', 'courses'));
    }

    /**
     * Send a new message.
     */
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:5000',
            'course_id' => 'nullable|exists:courses,id',
        ]);
        
        $teacher = Auth::user();
        $student = User::findOrFail($request->receiver_id);
        
        // Verify student is in teacher's course
        $courseIds = $teacher->teachingCourses()->pluck('id');
        $isEnrolled = $student->enrolledCourses()
            ->whereIn('course_id', $courseIds)
            ->exists();
            
        if (!$isEnrolled) {
            return response()->json(['error' => 'You can only message students from your courses.'], 403);
        }
        
        $message = Message::create([
            'sender_id' => $teacher->id,
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
            'course_id' => $request->course_id,
            'is_read' => false,
        ]);
        
        // Load relationships for the response
        $message->load('sender', 'receiver');
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'html' => view('teacher.messages.partials.message', compact('message'))->render(),
            ]);
        }
        
        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    /**
     * Get unread messages count (for AJAX polling).
     */
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Mark all messages from a student as read.
     */
    public function markAsRead($studentId)
    {
        Message::where('sender_id', $studentId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        return response()->json(['success' => true]);
    }
}