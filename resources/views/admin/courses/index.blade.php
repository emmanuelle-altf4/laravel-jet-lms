@extends('layouts.admin')

@section('header', 'Course Management')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e1e1e;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: #666;
        font-size: 0.875rem;
    }

    .teacher-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .teacher-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .teacher-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .teacher-avatar {
        width: 48px;
        height: 48px;
        background: #1e1e1e;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .teacher-details h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .teacher-details p {
        color: #666;
        font-size: 0.875rem;
    }

    .teacher-stats {
        display: flex;
        gap: 2rem;
        color: #666;
        font-size: 0.875rem;
    }

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .course-card {
        background: #fafafa;
        border-radius: 10px;
        padding: 1.25rem;
        border: 1px solid #f0f0f0;
        transition: all 0.2s;
    }

    .course-card:hover {
        border-color: #1e1e1e;
        transform: translateY(-2px);
    }

    .course-code {
        font-size: 0.75rem;
        color: #1e1e1e;
        background: #eaeaea;
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        margin-bottom: 0.75rem;
    }

    .course-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .course-meta {
        display: flex;
        gap: 1rem;
        margin: 1rem 0;
        font-size: 0.875rem;
        color: #666;
    }

    .course-meta span {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .course-status {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-top: 0.5rem;
    }

    .status-active {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .status-inactive {
        background: #fee9e9;
        color: #b71c1c;
    }

    .view-btn {
        display: inline-block;
        margin-top: 1rem;
        padding: 0.5rem 1rem;
        background: #1e1e1e;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 0.875rem;
        transition: background 0.2s;
    }

    .view-btn:hover {
        background: #333;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #666;
        background: #fafafa;
        border-radius: 12px;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .teacher-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .courses-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_courses'] }}</div>
        <div class="stat-label">Total Courses</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['active_courses'] }}</div>
        <div class="stat-label">Active Courses</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_teachers_with_courses'] }}</div>
        <div class="stat-label">Teachers with Courses</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_students_enrolled'] }}</div>
        <div class="stat-label">Total Enrollments</div>
    </div>
</div>

<!-- Courses by Teacher -->
@forelse($teachers as $teacher)
    <div class="teacher-section">
        <div class="teacher-header">
            <div class="teacher-info">
                <div class="teacher-avatar">
                    {{ substr($teacher->name, 0, 1) }}
                </div>
                <div class="teacher-details">
                    <h3>{{ $teacher->name }}</h3>
                    <p>{{ $teacher->email }}</p>
                </div>
            </div>
            <div class="teacher-stats">
                <span>📚 {{ $teacher->teachingCourses->count() }} Courses</span>
                <span>👥 {{ $teacher->teachingCourses->sum('students_count') }} Students</span>
            </div>
        </div>

        <div class="courses-grid">
            @foreach($teacher->teachingCourses as $course)
                <div class="course-card">
                    <span class="course-code">{{ $course->code }}</span>
                    <h4 class="course-title">{{ $course->name }}</h4>
                    <p style="color: #666; font-size: 0.875rem; margin-bottom: 1rem;">
                        {{ Str::limit($course->description, 80) }}
                    </p>
                    
                    <div class="course-meta">
                        <span>👥 {{ $course->students_count }} students</span>
                        <span>📝 {{ $course->assessments->count() }} assessments</span>
                        <span>⏱️ {{ $course->credits }} credits</span>
                    </div>

                    <div>
                        <span class="course-status {{ $course->status == 'active' ? 'status-active' : 'status-inactive' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </div>

                    <a href="{{ route('admin.courses.show', $course->id) }}" class="view-btn">
                        View Details →
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="empty-state">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ccc" style="margin: 0 auto 1rem;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Courses Found</h3>
        <p>Teachers haven't created any courses yet.</p>
    </div>
@endforelse
@endsection