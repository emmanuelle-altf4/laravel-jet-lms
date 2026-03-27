@extends('layouts.teacher')

@section('header', 'Grade - ' . $assessment->title)

@section('content')
<style>
    .assessment-header {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .assessment-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .assessment-info h1 {
        font-size: 1.5rem;
        font-weight: 600;
    }

    .assessment-meta {
        display: flex;
        gap: 2rem;
        color: #666;
        font-size: 0.875rem;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
    }

    .meta-label {
        font-size: 0.75rem;
        color: #999;
        margin-bottom: 0.25rem;
    }

    .meta-value {
        font-weight: 500;
        color: #1e1e1e;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f0f0f0;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e1e1e;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #666;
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
    }

    .submissions-table td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        background: #667eea;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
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

    .grade-form {
        display: flex;
        gap: 0.5rem;
        align-items: center;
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

    .feedback-input {
        flex: 1;
        padding: 0.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    .btn-save {
        background: #667eea;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-save:hover {
        background: #5a67d8;
    }

    .btn-view {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.75rem;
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

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        color: #666;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-back {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
    }

    .btn-back:hover {
        background: #e4e4e4;
    }

    @media (max-width: 768px) {
        .assessment-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .assessment-meta {
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .grade-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .submissions-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<!-- Assessment Header -->
<div class="assessment-header">
    <div class="assessment-info">
        <h1>{{ $assessment->title }}</h1>
        <a href="{{ route('teacher.grades.course', $assessment->course->id) }}" class="btn-view">View Course Grades</a>
    </div>
    
    <div class="assessment-meta">
        <div class="meta-item">
            <span class="meta-label">Course</span>
            <span class="meta-value">{{ $assessment->course->name }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Type</span>
            <span class="meta-value">{{ ucfirst($assessment->type) }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Total Marks</span>
            <span class="meta-value">{{ $assessment->total_marks }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Passing Marks</span>
            <span class="meta-value">{{ $assessment->passing_marks }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Due Date</span>
            <span class="meta-value">{{ \Carbon\Carbon::parse($assessment->end_date)->format('M d, Y H:i') }}</span>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-number">{{ $assessment->submissions->count() }}</div>
            <div class="stat-label">Total Submissions</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $assessment->submissions->whereNotNull('marks_obtained')->count() }}</div>
            <div class="stat-label">Graded</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $assessment->submissions->whereNull('marks_obtained')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-item">
            @php
                $avgGrade = $assessment->submissions->whereNotNull('marks_obtained')->avg('marks_obtained');
            @endphp
            <div class="stat-number">{{ $avgGrade ? number_format($avgGrade, 1) : '—' }}</div>
            <div class="stat-label">Average Grade</div>
        </div>
    </div>
</div>

<!-- Submissions Table -->
@if($assessment->submissions->count() > 0)
    <table class="submissions-table">
        <thead>
            <tr>
                <th>Student</th>
                <th>Student ID</th>
                <th>Submitted</th>
                <th>Status</th>
                <th>Grade</th>
                <th>Feedback</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assessment->submissions as $submission)
                <tr>
                    <td>
                        <div class="student-info">
                            <div class="student-avatar">
                                {{ substr($submission->student->name, 0, 1) }}
                            </div>
                            <span>{{ $submission->student->name }}</span>
                        </div>
                    </td>
                    <td>{{ $submission->student->student_id ?? '—' }}</td>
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
                            <span class="grade-display {{ $submission->marks_obtained >= $assessment->passing_marks ? 'grade-high' : 'grade-low' }}">
                                {{ $submission->marks_obtained }}/{{ $assessment->total_marks }}
                                ({{ round(($submission->marks_obtained / $assessment->total_marks) * 100) }}%)
                            </span>
                        @else
                            <span class="grade-display" style="color: #999;">Not graded</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('teacher.grades.update', $submission) }}" class="grade-form">
                            @csrf
                            <input type="text" name="feedback" class="feedback-input" placeholder="Feedback" value="{{ $submission->feedback }}">
                        </td>
                        <td>
                            <input type="number" name="marks_obtained" class="grade-input" 
                                   placeholder="Grade" value="{{ $submission->marks_obtained }}"
                                   min="0" max="{{ $assessment->total_marks }}">
                            <button type="submit" class="btn-save">Save</button>
                        </form>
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
        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Submissions Yet</h3>
        <p>Students haven't submitted this assessment yet.</p>
    </div>
@endif

<!-- Action Buttons -->
<div class="action-buttons">
    <a href="{{ route('teacher.grades.index') }}" class="btn-back">← Back to Grade Management</a>
</div>
@endsection