<?php
//for inquiries contact dev
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class TeacherManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::teachers()->withCount('teachingCourses as courses_count');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status !== 'all') {
            if ($request->status === 'active') {
                $query->where('is_active', true)->whereNotNull('approved_at');
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false)->whereNotNull('approved_at');
            } elseif ($request->status === 'pending') {
                $query->whereNull('approved_at');
            }
        }

       
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $teachers = $query->paginate(10)->withQueryString();

     
        $stats = [
            'total' => User::teachers()->count(),
            'active' => User::teachers()->where('is_active', true)->whereNotNull('approved_at')->count(),
            'pending' => User::teachers()->whereNull('approved_at')->count(),
            'inactive' => User::teachers()->where('is_active', false)->whereNotNull('approved_at')->count(),
        ];

        return view('admin.teachers.index', compact('teachers', 'stats'));
    }

  
    public function create()
    {
        return view('admin.teachers.create');
    }

  
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'qualification' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'join_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $teacher = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'teacher',
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'is_active' => $request->has('is_active') ? true : false,
            'approved_at' => $request->has('is_active') ? now() : null,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

  
    public function show($id)
    {
        $teacher = User::teachers()
            ->with(['teachingCourses' => function($query) {
                $query->withCount('students');
            }])
            ->withCount('teachingCourses as total_courses')
            ->findOrFail($id);

        return view('admin.teachers.show', compact('teacher'));
    }

    
    public function edit($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        return view('admin.teachers.edit', compact('teacher'));
    }

   
    public function update(Request $request, $id)
    {
        $teacher = User::teachers()->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'qualification' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'join_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $teacher->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

 
    public function approve($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        $teacher->update([
            'approved_at' => now(),
            'is_active' => true
        ]);

        return redirect()->back()->with('success', 'Teacher approved successfully.');
    }

   
    public function toggleStatus($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        $teacher->update([
            'is_active' => !$teacher->is_active
        ]);

        $status = $teacher->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Teacher {$status} successfully.");
    }

  
    public function destroy($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        
     
        if ($teacher->teachingCourses()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete teacher because they have assigned courses.');
        }

        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Show teacher kors.
     */
    public function courses($id)
    {
        $teacher = User::teachers()->findOrFail($id);
        $courses = $teacher->teachingCourses()
            ->withCount('students')
            ->with('assessments')
            ->paginate(10);

        return view('admin.teachers.courses', compact('teacher', 'courses'));
    }
}