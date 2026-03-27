<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of teachers.
     */
    public function teachers(Request $request)
    {
        $query = User::teachers()->with('teachingCourses');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status !== 'all') {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'pending') {
                $query->whereNull('approved_at');
            }
        }

        $teachers = $query->paginate(10);

        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Display the specified teacher.
     */
    public function showTeacher($id)
    {
        $teacher = User::teachers()->with('teachingCourses')->findOrFail($id);
        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Approve a teacher account.
     */
    public function approveTeacher($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        $teacher->update([
            'approved_at' => now(),
            'is_active' => true
        ]);

        return redirect()->back()->with('success', 'Teacher approved successfully.');
    }

    /**
     * Toggle teacher active status.
     */
    public function toggleTeacherStatus($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        $teacher->update([
            'is_active' => !$teacher->is_active
        ]);

        $status = $teacher->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Teacher {$status} successfully.");
    }
}