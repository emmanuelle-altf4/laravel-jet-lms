<?php

Route::get('/check-auth', function() {
    if(auth()->check()) {
        return "Logged in as: " . auth()->user()->name . " (" . auth()->user()->email . ")";
    } else {
        return "NOT LOGGED IN";
    }
});

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\TeacherManagementController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Protected routes
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    
    // Dashboard - accessible to all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes (from Jetstream)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    
    // Course routes (for students/teachers)
    Route::resource('courses', CourseController::class);
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::delete('/courses/{course}/unenroll', [CourseController::class, 'unenroll'])->name('courses.unenroll');
    
    // Assessment routes
    Route::resource('assessments', AssessmentController::class);
    Route::post('/assessments/{assessment}/submit', [AssessmentController::class, 'submit'])->name('assessments.submit');
    Route::get('/assessments/{assessment}/submissions', [AssessmentController::class, 'submissions'])->name('assessments.submissions');
    Route::post('/assessments/submissions/{submission}/grade', [AssessmentController::class, 'grade'])->name('assessments.grade');
    
    // Announcement routes
    Route::resource('announcements', AnnouncementController::class);
    Route::post('/announcements/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('announcements.publish');
    
    // ADMIN ROUTES
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        
        // TEACHER MANAGEMENT ROUTES
        Route::prefix('teachers')->name('teachers.')->group(function () {
            Route::get('/', [TeacherManagementController::class, 'index'])->name('index');
            Route::get('/create', [TeacherManagementController::class, 'create'])->name('create');
            Route::post('/', [TeacherManagementController::class, 'store'])->name('store');
            Route::get('/{id}', [TeacherManagementController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [TeacherManagementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TeacherManagementController::class, 'update'])->name('update');
            Route::post('/{id}/approve', [TeacherManagementController::class, 'approve'])->name('approve');
            Route::post('/{id}/toggle-status', [TeacherManagementController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}', [TeacherManagementController::class, 'destroy'])->name('destroy');
        });
        
        // USER MANAGEMENT ROUTES (for students and general user management)
        Route::resource('users', UserManagementController::class);
        Route::post('/users/{user}/approve', [UserManagementController::class, 'approve'])->name('users.approve');
        Route::post('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
        
        // ADMIN COURSE ROUTES
        Route::prefix('courses')->name('courses.')->group(function () {
            Route::get('/', [AdminCourseController::class, 'index'])->name('index');
            Route::get('/teacher/{teacherId}', [AdminCourseController::class, 'teacherCourses'])->name('teacher');
            Route::get('/{id}', [AdminCourseController::class, 'show'])->name('show');
        });
    });
    
    // TEACHER ROUTES
    Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
        
        // Original teacher routes (rename to avoid conflict)
        Route::get('/old-courses', [CourseController::class, 'teacherCourses'])->name('old.courses');
        Route::get('/pending-grading', [AssessmentController::class, 'pendingGrading'])->name('pending.grading');
        
        // Course
        Route::resource('courses', App\Http\Controllers\Teacher\CourseController::class)
            ->names([
                'index' => 'courses.index',
                'create' => 'courses.create',
                'store' => 'courses.store',
                'show' => 'courses.show',
                'edit' => 'courses.edit',
                'update' => 'courses.update',
                'destroy' => 'courses.destroy',
            ]);
        
        // Assessment
        Route::resource('assessments', App\Http\Controllers\Teacher\AssessmentController::class);
        Route::get('/assessments/{assessment}/submissions', [App\Http\Controllers\Teacher\AssessmentController::class, 'submissions'])->name('assessments.submissions');
        Route::post('/submissions/{submission}/grade', [App\Http\Controllers\Teacher\AssessmentController::class, 'grade'])->name('submissions.grade');
        
        // Grade
        Route::prefix('grades')->name('grades.')->group(function () {
            Route::get('/', [App\Http\Controllers\Teacher\GradeController::class, 'index'])->name('index');
            Route::get('/course/{course}', [App\Http\Controllers\Teacher\GradeController::class, 'courseGrades'])->name('course');
            Route::get('/assessment/{assessment}', [App\Http\Controllers\Teacher\GradeController::class, 'assessmentGrades'])->name('assessment');
            Route::post('/submission/{submission}', [App\Http\Controllers\Teacher\GradeController::class, 'update'])->name('update');
        });
        
        // Announcement 
        Route::resource('announcements', App\Http\Controllers\Teacher\AnnouncementController::class);
        Route::post('/announcements/{announcement}/publish', [App\Http\Controllers\Teacher\AnnouncementController::class, 'publish'])->name('announcements.publish');
        
        // Message
        Route::prefix('messages')->name('messages.')->group(function () {
            Route::get('/', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('index');
            Route::get('/{studentId}', [App\Http\Controllers\Teacher\MessageController::class, 'conversation'])->name('conversation');
            Route::post('/send', [App\Http\Controllers\Teacher\MessageController::class, 'send'])->name('send');
            Route::get('/unread/count', [App\Http\Controllers\Teacher\MessageController::class, 'unreadCount'])->name('unread');
            Route::post('/{studentId}/mark-read', [App\Http\Controllers\Teacher\MessageController::class, 'markAsRead'])->name('mark-read');
        });
        
      
        Route::prefix('modules')->name('modules.')->group(function () {
            Route::get('/', [App\Http\Controllers\Teacher\ModuleController::class, 'index'])->name('index');
            Route::get('/course/{courseId}', [App\Http\Controllers\Teacher\ModuleController::class, 'courseModules'])->name('course');
            Route::get('/create', [App\Http\Controllers\Teacher\ModuleController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Teacher\ModuleController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\Teacher\ModuleController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [App\Http\Controllers\Teacher\ModuleController::class, 'edit'])->name('edit');
            Route::put('/{id}', [App\Http\Controllers\Teacher\ModuleController::class, 'update'])->name('update');
            Route::post('/{id}/add-content', [App\Http\Controllers\Teacher\ModuleController::class, 'addContent'])->name('add-content');
            Route::post('/{id}/reorder', [App\Http\Controllers\Teacher\ModuleController::class, 'reorderContent'])->name('reorder');
            Route::delete('/{id}', [App\Http\Controllers\Teacher\ModuleController::class, 'destroy'])->name('destroy');
            Route::delete('/content/{contentId}', [App\Http\Controllers\Teacher\ModuleController::class, 'destroyContent'])->name('destroy-content');
        });
    });
    
    // STUDENT ROUTES
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/my-courses', [CourseController::class, 'myCourses'])->name('my-courses');
        Route::get('/grades', [AssessmentController::class, 'myGrades'])->name('grades');
    });
    
});