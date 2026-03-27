@extends('layouts.teacher')

@section('header', 'Teacher Dashboard')

@section('content')
<div style="padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px;">
        <h1 style="font-size: 32px; margin: 0;">Welcome back, {{ auth()->user()->name }}! 👋</h1>
    </div>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 36px; font-weight: bold;">{{ $data['stats']['total_courses'] ?? 0 }}</div>
            <div style="color: #666;">Total Courses</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 36px; font-weight: bold;">{{ $data['stats']['total_students'] ?? 0 }}</div>
            <div style="color: #666;">Total Students</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 36px; font-weight: bold;">{{ $data['stats']['pending_grading'] ?? 0 }}</div>
            <div style="color: #666;">Pending Grading</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 36px; font-weight: bold;">{{ $data['stats']['total_assessments'] ?? 0 }}</div>
            <div style="color: #666;">Assessments</div>
        </div>
    </div>

    <div style="margin-bottom: 30px;">
        <a href="{{ route('teacher.courses.create') }}" style="background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; margin-right: 10px;">+ Create Course</a>
        <a href="{{ route('teacher.assessments.create') }}" style="background: #764ba2; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; margin-right: 10px;">+ New Assessment</a>
        <a href="{{ route('teacher.announcements.create') }}" style="background: #48bb78; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;">+ Announcement</a>
    </div>

    <h2 style="font-size: 24px; margin-bottom: 20px;">My Courses</h2>
    
    @if(isset($data['recentCourses']) && count($data['recentCourses']) > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
            @foreach($data['recentCourses'] as $course)
                <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <div style="color: #667eea; font-weight: bold; margin-bottom: 10px;">{{ $course->code }}</div>
                    <h3 style="font-size: 20px; margin-bottom: 10px;">{{ $course->name }}</h3>
                    <p style="color: #666; margin-bottom: 15px;">{{ Str::limit($course->description, 100) }}</p>
                    <div style="display: flex; gap: 15px; color: #666; margin-bottom: 15px;">
                        <span>👥 {{ $course->students_count }} students</span>
                        <span>📝 {{ $course->assessments_count }} assessments</span>
                    </div>
                    <a href="{{ route('teacher.courses.show', $course) }}" style="display: inline-block; padding: 8px 16px; background: #f0f0f0; color: #333; text-decoration: none; border-radius: 6px;">View Course</a>
                </div>
            @endforeach
        </div>
    @else
        <div style="background: #f8f9fa; padding: 40px; text-align: center; border-radius: 12px;">
            <p>No courses yet. Create your first course!</p>
        </div>
    @endif
</div>
@endsection