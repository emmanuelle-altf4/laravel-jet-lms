@extends('layouts.admin')

@section('header', 'Teacher Details')

@section('content')
<style>
    .profile-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        background: #1e1e1e;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 600;
    }

    .profile-title h2 {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .profile-title p {
        color: #666;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-item {
        background: #fafafa;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e1e1e;
    }

    .stat-label {
        color: #666;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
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
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-weight: 500;
        color: #1e1e1e;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 2rem 0 1rem;
    }

    .courses-table {
        width: 100%;
        border-collapse: collapse;
    }

    .courses-table th {
        text-align: left;
        padding: 1rem 0.5rem;
        color: #666;
        font-weight: 500;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .courses-table td {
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

    .badge-inactive {
        background: #fee9e9;
        color: #b71c1c;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #f0f0f0;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #1e1e1e;
        color: white;
    }

    .btn-primary:hover {
        background: #333;
    }

    .btn-edit {
        background: #f0f0f0;
        color: #1e1e1e;
    }

    .btn-edit:hover {
        background: #e4e4e4;
    }

    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        
        .stats-grid,
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            {{ substr($teacher->name, 0, 1) }}
        </div>
        <div class="profile-title">
            <h2>{{ $teacher->name }}</h2>
            <p>{{ $teacher->email }}</p>
            <div style="margin-top: 0.5rem;">
                @if(!$teacher->approved_at)
                    <span class="badge status-pending">Pending Approval</span>
                @elseif($teacher->is_active)
                    <span class="badge badge-active">Active</span>
                @else
                    <span class="badge badge-inactive">Inactive</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-number">{{ $teacher->total_courses ?? 0 }}</div>
            <div class="stat-label">Total Courses</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $teacher->teachingCourses->sum('students_count') }}</div>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $teacher->teachingCourses->sum(function($course) { return $course->assessments->count(); }) }}</div>
            <div class="stat-label">Assessments</div>
        </div>
    </div>

    <!-- Personal Information -->
    <h3 class="section-title">Personal Information</h3>
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Phone Number</div>
            <div class="info-value">{{ $teacher->phone ?? '—' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Date of Birth</div>
            <div class="info-value">{{ $teacher->date_of_birth ? $teacher->date_of_birth->format('M d, Y') : '—' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Address</div>
            <div class="info-value">{{ $teacher->address ?? '—' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Member Since</div>
            <div class="info-value">{{ $teacher->created_at->format('M d, Y') }}</div>
        </div>
    </div>

    <!-- Professional Information -->
    <h3 class="section-title">Professional Information</h3>
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Qualification</div>
            <div class="info-value">{{ $teacher->qualification ?? '—' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Specialization</div>
            <div class="info-value">{{ $teacher->specialization ?? '—' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Join Date</div>
            <div class="info-value">{{ $teacher->join_date ? $teacher->join_date->format('M d, Y') : '—' }}</div>
        </div>
    </div>

    <!-- Courses -->
    <h3 class="section-title">Assigned Courses</h3>
    @if($teacher->teachingCourses->count() > 0)
        <table class="courses-table">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Students</th>
                    <th>Assessments</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teacher->teachingCourses as $course)
                <tr>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->students_count }}</td>
                    <td>{{ $course->assessments->count() }}</td>
                    <td>
                        <span class="badge {{ $course->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #666; text-align: center; padding: 2rem;">No courses assigned yet.</p>
    @endif

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-edit">
            ✏️ Edit Teacher
        </a>
        
        @if(!$teacher->approved_at)
            <form method="POST" action="{{ route('admin.teachers.approve', $teacher->id) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-primary">
                    ✅ Approve Teacher
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.teachers.toggle-status', $teacher->id) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn {{ $teacher->is_active ? 'btn-deactivate' : 'btn-primary' }}">
                    {{ $teacher->is_active ? '🔴 Deactivate' : '🟢 Activate' }}
                </button>
            </form>
        @endif

        <a href="{{ route('admin.teachers.index') }}" class="btn btn-edit">
            ← Back to List
        </a>
    </div>
</div>
@endsection