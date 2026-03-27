@extends('layouts.teacher')

@section('header', 'Grades - ' . $course->name)

@section('content')
<style>
    .course-header {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .course-info h1 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .course-meta {
        color: #666;
        font-size: 0.875rem;
    }

    .btn-back {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.875rem;
    }

    .grades-table-container {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        overflow-x: auto;
    }

    .grades-table {
        width: 100%;
        border-collapse: collapse;
    }

    .grades-table th {
        background: #f8f9fa;
        text-align: left;
        padding: 1rem 0.5rem;
        color: #666;
        font-weight: 500;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
        position: sticky;
        top: 0;
        background: white;
    }

    .grades-table td {
        padding: 1rem 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .grades-table tr:hover {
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

    .grade-cell {
        text-align: center;
    }

    .grade-value {
        font-weight: 600;
    }

    .grade-high {
        color: #0a7e0a;
    }

    .grade-low {
        color: #b71c1c;
    }

    .grade-missing {
        color: #999;
        font-style: italic;
    }

    .assessment-header {
        writing-mode: vertical-lr;
        transform: rotate(180deg);
        height: 100px;
        white-space: nowrap;
        font-weight: 500;
        color: #1e1e1e;
    }

    .total-row {
        background: #f8f9fa;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        color: #666;
    }

    @media (max-width: 768px) {
        .grades-table {
            display: block;
            overflow-x: auto;
        }
        
        .assessment-header {
            writing-mode: horizontal-tb;
            transform: none;
            height: auto;
        }
    }
</style>

<!-- Course Header -->
<div class="course-header">
    <div class="course-info">
        <h1>{{ $course->name }}</h1>
        <div class="course-meta">
            {{ $course->code }} • {{ $course->students->count() }} students • {{ $course->assessments->count() }} assessments
        </div>
    </div>
    <a href="{{ route('teacher.grades.index') }}" class="btn-back">← Back to Grades</a>
</div>

<!-- Grades Table -->
@if($course->students->count() > 0 && $course->assessments->count() > 0)
    <div class="grades-table-container">
        <table class="grades-table">
            <thead>
                <tr>
                    <th>Student</th>
                    @foreach($course->assessments as $assessment)
                        <th class="text-center">
                            <div>{{ $assessment->title }}</div>
                            <small style="color: #999; font-weight: normal;">({{ $assessment->total_marks }} pts)</small>
                        </th>
                    @endforeach
                    <th class="text-center">Average</th>
                </tr>
            </thead>
            <tbody>
                @foreach($course->students as $student)
                    <tr>
                        <td>
                            <div class="student-info">
                                <div class="student-avatar">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-weight: 500;">{{ $student->name }}</div>
                                    <small style="color: #999;">{{ $student->student_id ?? 'No ID' }}</small>
                                </div>
                            </div>
                        </td>
                        
                        @php
                            $totalScore = 0;
                            $totalPossible = 0;
                        @endphp
                        
                        @foreach($course->assessments as $assessment)
                            @php
                                $submission = $submissions[$student->id] ?? collect();
                                $studentSubmission = $submission->firstWhere('assessment_id', $assessment->id);
                                $totalPossible += $assessment->total_marks;
                            @endphp
                            
                            <td class="grade-cell">
                                @if($studentSubmission && $studentSubmission->marks_obtained)
                                    @php
                                        $totalScore += $studentSubmission->marks_obtained;
                                        $percentage = ($studentSubmission->marks_obtained / $assessment->total_marks) * 100;
                                    @endphp
                                    <div class="grade-value {{ $percentage >= 60 ? 'grade-high' : 'grade-low' }}">
                                        {{ $studentSubmission->marks_obtained }}
                                    </div>
                                    <small style="color: #999;">/{{ $assessment->total_marks }}</small>
                                @else
                                    <span class="grade-missing">—</span>
                                @endif
                            </td>
                        @endforeach
                        
                        <td class="grade-cell">
                            @if($totalPossible > 0)
                                @php
                                    $averagePercentage = ($totalScore / $totalPossible) * 100;
                                @endphp
                                <div class="grade-value {{ $averagePercentage >= 60 ? 'grade-high' : 'grade-low' }}">
                                    {{ number_format($averagePercentage, 1) }}%
                                </div>
                            @else
                                <span class="grade-missing">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                
                <!-- Class Average Row -->
                <tr class="total-row">
                    <td><strong>Class Average</strong></td>
                    @foreach($course->assessments as $assessment)
                        @php
                            $classTotal = 0;
                            $classCount = 0;
                            foreach($course->students as $student) {
                                $submission = $submissions[$student->id] ?? collect();
                                $studentSubmission = $submission->firstWhere('assessment_id', $assessment->id);
                                if($studentSubmission && $studentSubmission->marks_obtained) {
                                    $classTotal += $studentSubmission->marks_obtained;
                                    $classCount++;
                                }
                            }
                            $classAvg = $classCount > 0 ? $classTotal / $classCount : 0;
                        @endphp
                        <td class="grade-cell">
                            <strong>{{ number_format($classAvg, 1) }}</strong>
                            <small style="color: #999;">/{{ $assessment->total_marks }}</small>
                        </td>
                    @endforeach
                    <td class="grade-cell">
                        @php
                            $overallTotal = 0;
                            $overallCount = 0;
                            foreach($course->students as $student) {
                                $studentTotal = 0;
                                $studentPossible = 0;
                                foreach($course->assessments as $assessment) {
                                    $submission = $submissions[$student->id] ?? collect();
                                    $studentSubmission = $submission->firstWhere('assessment_id', $assessment->id);
                                    if($studentSubmission && $studentSubmission->marks_obtained) {
                                        $studentTotal += $studentSubmission->marks_obtained;
                                        $studentPossible += $assessment->total_marks;
                                    }
                                }
                                if($studentPossible > 0) {
                                    $overallTotal += ($studentTotal / $studentPossible) * 100;
                                    $overallCount++;
                                }
                            }
                            $overallAvg = $overallCount > 0 ? $overallTotal / $overallCount : 0;
                        @endphp
                        <strong>{{ number_format($overallAvg, 1) }}%</strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@else
    <div class="empty-state">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ccc" style="margin: 0 auto 1rem;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        @if($course->students->count() == 0)
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Students Enrolled</h3>
            <p>This course has no students enrolled yet.</p>
        @else
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Assessments Created</h3>
            <p>Create assessments to start grading.</p>
            <a href="{{ route('teacher.assessments.create', ['course_id' => $course->id]) }}" class="btn-view" style="margin-top: 1rem;">Create Assessment</a>
        @endif
    </div>
@endif
@endsection