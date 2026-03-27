@extends('layouts.teacher')

@section('header', 'Grade Management')

@section('content')
<style>
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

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

    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .filter-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #1e1e1e;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-group label {
        font-size: 0.75rem;
        color: #666;
        margin-bottom: 0.25rem;
    }

    .filter-group select, .filter-group input {
        padding: 0.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
        justify-content: flex-end;
    }

    .btn-filter {
        background: #667eea;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-reset {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.5rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.875rem;
    }

    .submissions-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .submissions-table th {
        background: #f8f9fa;
        text-align: left;
        padding: 1rem;
        color: #666;
        font-weight: 500;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .submissions-table td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .submissions-table tr:last-child td {
        border-bottom: none;
    }

    .submissions-table tr:hover {
        background: #f8f9fa;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .student-avatar {
        width: 36px;
        height: 36px;
        background: #667eea;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .student-details {
        display: flex;
        flex-direction: column;
    }

    .student-name {
        font-weight: 500;
        color: #1e1e1e;
    }

    .student-id {
        font-size: 0.75rem;
        color: #999;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-pending {
        background: #fff3e0;
        color: #b45f06;
    }

    .badge-graded {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .badge-late {
        background: #fee9e9;
        color: #b71c1c;
    }

    .grade-input {
        width: 80px;
        padding: 0.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        text-align: center;
    }

    .grade-input:focus {
        outline: none;
        border-color: #667eea;
    }

    .grade-display {
        font-weight: 600;
    }

    .grade-high {
        color: #0a7e0a;
    }

    .grade-low {
        color: #b71c1c;
    }

    .btn-grade {
        background: #667eea;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-grade:hover {
        background: #5a67d8;
    }

    .btn-view {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.875rem;
        display: inline-block;
    }

    .btn-view:hover {
        background: #e4e4e4;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        color: #666;
    }

    .pagination {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .submissions-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<!-- Header -->
<div class="header-actions">
    <h2 style="font-size: 1.5rem; font-weight: 600;">Grade Management</h2>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_pending'] ?? 0 }}</div>
        <div class="stat-label">Pending Grading</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_graded'] ?? 0 }}</div>
        <div class="stat-label">Graded</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_submissions'] ?? 0 }}</div>
        <div class="stat-label">Total Submissions</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['avg_score'] ?? 0 }}%</div>
        <div class="stat-label">Average Score</div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">Filter Submissions</div>
    <form method="GET" action="{{ route('teacher.grades.index') }}">
        <div class="filter-grid">
            <div class="filter-group">
                <label>Course</label>
                <select name="course_id">
                    <option value="">All Courses</option>
                    @foreach($courses ?? [] as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Assessment</label>
                <select name="assessment_id">
                    <option value="">All Assessments</option>
                    @foreach($assessments ?? [] as $assessment)
                        <option value="{{ $assessment->id }}" {{ request('assessment_id') == $assessment->id ? 'selected' : '' }}>
                            {{ $assessment->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="status">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="graded" {{ request('status') == 'graded' ? 'selected' : '' }}>Graded</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Search Student</label>
                <input type="text" name="search" placeholder="Name or ID..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn-filter">Apply Filters</button>
            <a href="{{ route('teacher.grades.index') }}" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

<!-- Submissions Table -->
@if($pendingSubmissions->count() > 0)
    <table class="submissions-table">
        <thead>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Assessment</th>
                <th>Submitted</th>
                <th>Status</th>
                <th>Grade</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendingSubmissions as $submission)
            <tr>
                <td>
                    <div class="student-info">
                        <div class="student-avatar">
                            {{ substr($submission->student->name, 0, 1) }}
                        </div>
                        <div class="student-details">
                            <span class="student-name">{{ $submission->student->name }}</span>
                            <span class="student-id">{{ $submission->student->student_id ?? 'No ID' }}</span>
                        </div>
                    </div>
                </td>
                <td>{{ $submission->assessment->course->name }}</td>
                <td>{{ $submission->assessment->title }}</td>
                <td>{{ \Carbon\Carbon::parse($submission->submitted_at)->format('M d, H:i') }}</td>
                <td>
                    @if($submission->status == 'late')
                        <span class="badge badge-late">Late</span>
                    @elseif($submission->marks_obtained)
                        <span class="badge badge-graded">Graded</span>
                    @else
                        <span class="badge badge-pending">Pending</span>
                    @endif
                </td>
                <td>
                    @if($submission->marks_obtained)
                        <span class="grade-display {{ $submission->marks_obtained >= $submission->assessment->passing_marks ? 'grade-high' : 'grade-low' }}">
                            {{ $submission->marks_obtained }}/{{ $submission->assessment->total_marks }}
                        </span>
                    @else
                        <span class="grade-display" style="color: #999;">—</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('teacher.grades.assessment', $submission->assessment->id) }}?student={{ $submission->student->id }}" class="btn-view">
                        Grade
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div class="empty-state">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ccc" style="margin: 0 auto 1rem;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Submissions Found</h3>
        <p style="margin-bottom: 1.5rem;">There are no submissions matching your criteria.</p>
        <a href="{{ route('teacher.grades.index') }}" class="btn-view">Clear Filters</a>
    </div>
@endif

<!-- Pagination -->
@if($pendingSubmissions->hasPages())
    <div class="pagination">
        {{ $pendingSubmissions->links() }}
    </div>
@endif
@endsection