@extends('layouts.admin')

@section('header', 'Course Details')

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
        color: #666;
        font-size: 1rem;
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

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-card {
        background: #fafafa;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
    }

    .info-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e1e1e;
        margin-bottom: 0.5rem;
    }

    .info-label {
        color: #666;
        font-size: 0.875rem;
    }

    .detail-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .detail-item {
        display: flex;
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-label {
        width: 150px;
        color: #666;
        font-weight: 500;
    }

    .detail-value {
        flex: 1;
        color: #1e1e1e;
    }

    .teacher-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: #fafafa;
        border-radius: 10px;
        padding: 1rem;
    }

    .teacher-avatar {
        width: 60px;
        height: 60px;
        background: #1e1e1e;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .teacher-details h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .teacher-details p {
        color: #666;
    }

    .students-table {
        width: 100%;
        border-collapse: collapse;
    }

    .students-table th {
        text-align: left;
        padding: 1rem 0.5rem;
        color: #666;
        font-weight: 500;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .students-table td {
        padding: 1rem 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .back-btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: #f0f0f0;
        color: #1e1e1e;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        margin-top: 2rem;
    }

    .back-btn:hover {
        background: #e4e4e4;
    }

    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .detail-item {
            flex-direction: column;
        }
        
        .detail-label {
            width: auto;
            margin-bottom: 0.25rem;
        }
    }
</style>

<div class="course-container">
    <!-- Course Header -->
    <div class="course-header">
        <div class="course-title">
            <h1>{{ $course->name }}</h1>
            <div class="course-code">{{ $course->code }}</div>
        </div>
        <div>
            <span class="status-badge {{ $course->status == 'active' ? 'status-active' : 'status-inactive' }}">
                {{ ucfirst($course->status) }}
            </span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="info-grid">
        <div class="info-card">
            <div class="info-value">{{ $course->students_count }}</div>
            <div class="info-label">Enrolled Students</div>
        </div>
        <div class="info-card">
            <div class="info-value">{{ $course->assessments->count() }}</div>
            <div class="info-label">Assessments</div>
        </div>
        <div class="info-card">
            <div class="info-value">{{ $course->credits }}</div>
            <div class="info-label">Credits</div>
        </div>
    </div>

    <!-- Course Details -->
    <!-- Course Details -->
<div class="detail-section">
    <h3 class="section-title">Course Information</h3>
    
    <div class="detail-item">
        <div class="detail-label">Description</div>
        <div class="detail-value">{{ $course->description ?? 'No description provided.' }}</div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Schedule</div>
        <div class="detail-value">
            @if($course->schedule)
                @foreach(json_decode($course->schedule, true) as $day => $time)
                    <div>{{ $day }}: {{ $time }}</div>
                @endforeach
            @else
                Not specified
            @endif
        </div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Room</div>
        <div class="detail-value">{{ $course->room ?? 'Not specified' }}</div>
    </div>

    <!-- REPLACE THIS ENTIRE BLOCK -->
   <!-- Find this block -->
<div class="detail-item">
    <div class="detail-label">Duration</div>
    <div class="detail-value">
        {{ \Carbon\Carbon::parse($course->start_date)->format('M d, Y') }} - 
        {{ \Carbon\Carbon::parse($course->end_date)->format('M d, Y') }}
    </div>
</div>
    <!-- END OF REPLACEMENT -->

    <div class="detail-item">
        <div class="detail-label">Max Students</div>
        <div class="detail-value">{{ $course->max_students }}</div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Academic Year</div>
        <div class="detail-value">{{ $course->academic_year ?? 'Not specified' }}</div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Semester</div>
        <div class="detail-value">{{ $course->semester ?? 'Not specified' }}</div>
    </div>
</div>

    <!-- Teacher Information -->
    <div class="detail-section">
        <h3 class="section-title">Teacher Information</h3>
        <div class="teacher-info">
            <div class="teacher-avatar">
                {{ substr($course->teacher->name, 0, 1) }}
            </div>
            <div class="teacher-details">
                <h3>{{ $course->teacher->name }}</h3>
                <p>{{ $course->teacher->email }}</p>
                <p style="font-size: 0.875rem; margin-top: 0.25rem;">
                    📞 {{ $course->teacher->phone ?? 'No phone' }}
                </p>
            </div>
        </div>
    </div>

   <!-- Enrolled Students -->
<div class="detail-section">
    <h3 class="section-title">Enrolled Students ({{ $course->students_count }})</h3>
    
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
                    <!-- bug need pa ayusin -->
                    <td>{{ \Carbon\Carbon::parse($student->pivot->enrolled_at)->format('M d, Y') }}</td>
                    
                    <td>
                        <span class="status-badge {{ $student->pivot->status == 'enrolled' ? 'status-active' : 'status-inactive' }}" style="padding: 0.25rem 0.5rem;">
                            {{ ucfirst($student->pivot->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #666; text-align: center; padding: 2rem;">No students enrolled in this course yet.</p>
    @endif
</div>

    <!-- Back Button -->
    <a href="{{ route('admin.courses.index') }}" class="back-btn">← Back to Courses</a>
</div>
@endsection