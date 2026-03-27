@extends('layouts.teacher')

@section('header', 'My Courses')

@section('content')
<style>
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .btn-primary {
        background: #1e1e1e;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #333;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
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

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    .course-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        transition: all 0.2s;
    }

    .course-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-color: #667eea;
    }

    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .course-code {
        font-size: 0.75rem;
        color: #667eea;
        background: #f0f4ff;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-weight: 500;
    }

    .course-status {
        font-size: 0.75rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-weight: 500;
    }

    .status-active {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .status-inactive {
        background: #fee9e9;
        color: #b71c1c;
    }

    .course-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .course-meta {
        display: flex;
        gap: 1rem;
        margin: 1rem 0;
        color: #666;
        font-size: 0.875rem;
    }

    .course-meta span {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .progress-bar {
        width: 100%;
        height: 6px;
        background: #f0f0f0;
        border-radius: 3px;
        margin: 1rem 0;
    }

    .progress-fill {
        height: 6px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 3px;
    }

    .course-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
    }

    .btn-view {
        padding: 0.5rem 1rem;
        background: #f0f0f0;
        color: #1e1e1e;
        text-decoration: none;
        border-radius: 6px;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .btn-view:hover {
        background: #e4e4e4;
    }

    .btn-edit {
        padding: 0.5rem 1rem;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 0.875rem;
        margin-left: 0.5rem;
    }

    .btn-edit:hover {
        background: #5a67d8;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        color: #666;
        grid-column: 1 / -1;
    }

    .pagination {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .courses-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Header with Create Button -->
<div class="header-actions">
    <h2 style="font-size: 1.5rem; font-weight: 600;">My Courses</h2>
    <a href="{{ route('teacher.courses.create') }}" class="btn-primary">
        + Create New Course
    </a>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $courses->total() }}</div>
        <div class="stat-label">Total Courses</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $courses->sum('students_count') }}</div>
        <div class="stat-label">Total Students</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $courses->sum('assessments_count') }}</div>
        <div class="stat-label">Total Assessments</div>
    </div>
</div>

<!-- Courses Grid -->
<div class="courses-grid">
    @forelse($courses as $course)
        <div class="course-card">
            <div class="course-header">
                <span class="course-code">{{ $course->code }}</span>
                <span class="course-status {{ $course->status == 'active' ? 'status-active' : 'status-inactive' }}">
                    {{ ucfirst($course->status) }}
                </span>
            </div>
            
            <h3 class="course-title">{{ $course->name }}</h3>
            
            <p style="color: #666; font-size: 0.875rem; margin-bottom: 1rem;">
                {{ Str::limit($course->description, 100) }}
            </p>
            
            <div class="course-meta">
                <span>👥 {{ $course->students_count }} students</span>
                <span>📝 {{ $course->assessments_count }} assessments</span>
                <span>⏱️ {{ $course->credits }} credits</span>
            </div>
            
            <div class="progress-bar">
                @php
                    $progress = $course->students_count > 0 ? rand(30, 90) : 0;
                @endphp
                <div class="progress-fill" style="width: {{ $progress }}%"></div>
            </div>
            
            <div class="course-footer">
                <span style="font-size: 0.875rem; color: #666;">
                    {{ \Carbon\Carbon::parse($course->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($course->end_date)->format('M d, Y') }}
                </span>
                <div>
                    <a href="{{ route('teacher.courses.show', $course) }}" class="btn-view">View</a>
                    <a href="{{ route('teacher.courses.edit', $course) }}" class="btn-edit">Edit</a>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ccc" style="margin: 0 auto 1rem;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Courses Yet</h3>
            <p style="margin-bottom: 1.5rem;">Get started by creating your first course.</p>
            <a href="{{ route('teacher.courses.create') }}" class="btn-primary">Create Course</a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($courses->hasPages())
    <div class="pagination">
        {{ $courses->links() }}
    </div>
@endif
@endsection