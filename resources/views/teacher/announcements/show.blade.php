@extends('layouts.teacher')

@section('header', $announcement->title)

@section('content')
<style>
    .announcement-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        max-width: 800px;
        margin: 0 auto;
    }

    .priority-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .priority-urgent {
        background: #fee9e9;
        color: #b71c1c;
    }

    .priority-high {
        background: #fff3e0;
        color: #b45f06;
    }

    .priority-normal {
        background: #e1f5fe;
        color: #0288d1;
    }

    .priority-low {
        background: #f0f0f0;
        color: #666;
    }

    .announcement-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .announcement-title {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .announcement-meta {
        display: flex;
        gap: 2rem;
        color: #666;
        font-size: 0.875rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .target-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #f0f0f0;
        border-radius: 20px;
        font-size: 0.875rem;
    }

    .course-tag {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #e6f7e6;
        color: #0a7e0a;
        border-radius: 20px;
        font-size: 0.875rem;
        margin-left: 0.5rem;
    }

    .announcement-content {
        margin-bottom: 2rem;
        padding: 1rem 0;
        line-height: 1.8;
        color: #1e1e1e;
    }

    .status-section {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 2rem;
    }

    .status-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .status-label {
        font-weight: 500;
        color: #666;
        width: 100px;
    }

    .status-value {
        color: #1e1e1e;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #f0f0f0;
    }

    .btn-primary {
        background: #667eea;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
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

    .btn-publish {
        background: #10b981;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
    }

    .btn-publish:hover {
        background: #059669;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #dc2626;
    }

    .btn-back {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .btn-back:hover {
        background: #e4e4e4;
    }

    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
        }
        
        .announcement-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>

<a href="{{ route('teacher.announcements.index') }}" class="btn-back">← Back to Announcements</a>

<div class="announcement-container">
    <!-- Priority Badge -->
    <div class="priority-badge priority-{{ $announcement->priority }}">
        {{ ucfirst($announcement->priority) }} Priority
    </div>

    <!-- Announcement Header -->
    <div class="announcement-header">
        <h1 class="announcement-title">{{ $announcement->title }}</h1>
        
        <div class="announcement-meta">
            <div class="meta-item">
                <span>📅 Created: {{ \Carbon\Carbon::parse($announcement->created_at)->format('F d, Y \a\t h:i A') }}</span>
            </div>
            @if($announcement->published_at)
                <div class="meta-item">
                    <span>✅ Published: {{ \Carbon\Carbon::parse($announcement->published_at)->format('F d, Y \a\t h:i A') }}</span>
                </div>
            @endif
            <div class="meta-item">
                <span>👤 Author: {{ $announcement->author->name }}</span>
            </div>
        </div>
    </div>

    <!-- Target Audience -->
    <div style="margin-bottom: 2rem;">
        <span class="target-badge">
            @if($announcement->target_audience == 'all')
                👥 Visible to Everyone
            @elseif($announcement->target_audience == 'students')
                🎓 Visible to All Students
            @elseif($announcement->target_audience == 'teachers')
                👨‍🏫 Visible to All Teachers
            @elseif($announcement->target_audience == 'specific_course')
                📚 Visible to Students in 
                @if($announcement->course)
                    <span class="course-tag">{{ $announcement->course->name }} ({{ $announcement->course->code }})</span>
                @endif
            @endif
        </span>
    </div>

    <!-- Announcement Content -->
    <div class="announcement-content">
        {!! nl2br(e($announcement->content)) !!}
    </div>

    <!-- Status Section -->
    <div class="status-section">
        <div class="status-item">
            <span class="status-label">Status:</span>
            <span class="status-value">
                @if($announcement->published_at)
                    <span style="color: #0a7e0a;">Published</span>
                @else
                    <span style="color: #b45f06;">Draft</span>
                @endif
            </span>
        </div>
        @if($announcement->expires_at)
            <div class="status-item">
                <span class="status-label">Expires:</span>
                <span class="status-value">{{ \Carbon\Carbon::parse($announcement->expires_at)->format('F d, Y') }}</span>
            </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('teacher.announcements.edit', $announcement) }}" class="btn-edit">Edit Announcement</a>
        
        @if(!$announcement->published_at)
            <form method="POST" action="{{ route('teacher.announcements.publish', $announcement) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-publish" onclick="return confirm('Publish this announcement? It will be visible to all targeted users.')">Publish Announcement</button>
            </form>
        @endif
        
        <form method="POST" action="{{ route('teacher.announcements.destroy', $announcement) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this announcement? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete">Delete Announcement</button>
        </form>
    </div>
</div>
@endsection