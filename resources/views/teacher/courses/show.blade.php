@extends('layouts.teacher')

@section('header', $course->name)

@section('content')
<style>
    .course-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .course-title h1 {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .course-code {
        color: #667eea;
        font-weight: 500;
    }

    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: #fafafa;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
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

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .btn-primary {
        background: #667eea;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary:hover {
        background: #5a67d8;
    }

    .btn-edit {
        background: #1e1e1e;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
    }

    .btn-edit:hover {
        background: #333;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .info-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .info-item {
        padding: 1rem;
        background: #fafafa;
        border-radius: 8px;
    }

    .info-label {
        color: #666;
        font-size: 0.75rem;
        text-transform: uppercase;
        margin-bottom: 0.25rem;
    }

    .info-value {
        font-weight: 500;
    }

    .students-table, .assessments-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .students-table th, .assessments-table th {
        text-align: left;
        padding: 1rem 0.5rem;
        color: #666;
        font-weight: 500;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .students-table td, .assessments-table td {
        padding: 1rem 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-active {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .badge-warning {
        background: #fff3e0;
        color: #b45f06;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="course-container">
    <!-- Course Header -->
    <div class="course-header">
        <div class="course-title">
            <h1>{{ $course->name }}</h1>
            <div class="course-code">{{ $course->code }} • {{ $course->credits }} credits</div>
        </div>
        <div>
            <span class="status-badge {{ $course->status == 'active' ? 'status-active' : 'status-inactive' }}">
                {{ ucfirst($course->status) }}
            </span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $course->students_count }}</div>
            <div class="stat-label">Enrolled Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $course->assessments->count() }}</div>
            <div class="stat-label">Assessments</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $course->assessments->sum('submissions_count') }}</div>
            <div class="stat-label">Submissions</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $course->max_students - $course->students_count }}</div>
            <div class="stat-label">Available Seats</div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('teacher.assessments.create', ['course_id' => $course->id]) }}" class="btn-primary">
            + Create Assessment
        </a>
        <a href="{{ route('teacher.courses.edit', $course) }}" class="btn-edit">
            Edit Course
        </a>
        <form method="POST" action="{{ route('teacher.courses.destroy', $course) }}" onsubmit="return confirm('Are you sure you want to delete this course?');" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">Delete Course</button>
        </form>
    </div>

    <!-- Course Details -->
    <div class="info-section">
        <h3 class="section-title">Course Details</h3>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Description</div>
                <div class="info-value">{{ $course->description ?? 'No description provided.' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Duration</div>
                <div class="info-value">
                    {{ \Carbon\Carbon::parse($course->start_date)->format('M d, Y') }} - 
                    {{ \Carbon\Carbon::parse($course->end_date)->format('M d, Y') }}
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Schedule</div>
                <div class="info-value">
                    @if($course->schedule)
                        @foreach(json_decode($course->schedule, true) as $day => $time)
                            <div>{{ $day }}: {{ $time }}</div>
                        @endforeach
                    @else
                        Not specified
                    @endif
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Room</div>
                <div class="info-value">{{ $course->room ?? 'Not specified' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Academic Year</div>
                <div class="info-value">{{ $course->academic_year ?? 'Not specified' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Semester</div>
                <div class="info-value">{{ $course->semester ?? 'Not specified' }}</div>
            </div>
        </div>
    </div>

    <!-- Enrolled Students -->
    <div class="info-section">
        <h3 class="section-title">Enrolled Students ({{ $course->students->count() }})</h3>
        @if($course->students->count() > 0)
            <table class="students-table">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Enrolled Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($course->students as $student)
                    <tr>
                        <td>{{ $student->student_id ?? '—' }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ \Carbon\Carbon::parse($student->pivot->enrolled_at)->format('M d, Y') }}</td>
                        <td>
                            <span class="badge {{ $student->pivot->status == 'enrolled' ? 'badge-active' : 'badge-warning' }}">
                                {{ ucfirst($student->pivot->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #666; text-align: center; padding: 2rem;">No students enrolled yet.</p>
        @endif
    </div>

    <!-- Assessments -->
    <div class="info-section">
        <h3 class="section-title">Assessments ({{ $course->assessments->count() }})</h3>
        @if($course->assessments->count() > 0)
            <table class="assessments-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Due Date</th>
                        <th>Submissions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($course->assessments as $assessment)
                    <tr>
                        <td>{{ $assessment->title }}</td>
                        <td>{{ ucfirst($assessment->type) }}</td>
                        <td>{{ \Carbon\Carbon::parse($assessment->end_date)->format('M d, Y') }}</td>
                        <td>{{ $assessment->submissions_count ?? 0 }}</td>
                        <td>
                            <span class="badge {{ $assessment->status == 'published' ? 'badge-active' : 'badge-warning' }}">
                                {{ ucfirst($assessment->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('teacher.assessments.show', $assessment) }}" class="btn-view" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #666; text-align: center; padding: 2rem;">No assessments created yet.</p>
        @endif
    </div>
</div>
@endsection