@extends('layouts.teacher')

@section('header', 'Announcements')

@section('content')
<style>
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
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
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #5a67d8;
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

    .announcements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
    }

    .announcement-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }

    .announcement-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .priority-badge {
        position: absolute;
        top: 0;
        right: 0;
        padding: 0.25rem 1rem;
        font-size: 0.7rem;
        font-weight: 600;
        color: white;
    }

    .priority-urgent {
        background: #dc2626;
    }

    .priority-high {
        background: #f59e0b;
    }

    .priority-normal {
        background: #3b82f6;
    }

    .priority-low {
        background: #6b7280;
    }

    .announcement-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        padding-right: 60px;
    }

    .announcement-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e1e1e;
        margin-bottom: 0.25rem;
    }

    .announcement-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.75rem;
        color: #999;
        margin-bottom: 1rem;
    }

    .target-audience {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #f0f0f0;
        border-radius: 20px;
        font-size: 0.7rem;
        color: #666;
    }

    .course-tag {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #e6f7e6;
        color: #0a7e0a;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 0.5rem;
    }

    .announcement-content {
        color: #666;
        font-size: 0.875rem;
        line-height: 1.6;
        margin-bottom: 1rem;
        max-height: 100px;
        overflow: hidden;
        position: relative;
    }

    .announcement-content::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 40px;
        background: linear-gradient(transparent, white);
    }

    .announcement-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f0f0f0;
    }

    .announcement-date {
        font-size: 0.75rem;
        color: #999;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .status-published {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .status-draft {
        background: #f0f0f0;
        color: #666;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-view {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.75rem;
    }

    .btn-view:hover {
        background: #e4e4e4;
    }

    .btn-edit {
        background: #667eea;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.75rem;
    }

    .btn-edit:hover {
        background: #5a67d8;
    }

    .btn-publish {
        background: #10b981;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.75rem;
    }

    .btn-publish:hover {
        background: #059669;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.75rem;
    }

    .btn-delete:hover {
        background: #dc2626;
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
            grid-template-columns: repeat(2, 1fr);
        }
        
        .announcements-grid {
            grid-template-columns: 1fr;
        }
        
        .announcement-header {
            flex-direction: column;
        }
        
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

<!-- Header with Create Button -->
<div class="header-actions">
    <h2 style="font-size: 1.5rem; font-weight: 600;">Announcements</h2>
    <a href="{{ route('teacher.announcements.create') }}" class="btn-primary">
        + Create Announcement
    </a>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
        <div class="stat-label">Total Announcements</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['published'] ?? 0 }}</div>
        <div class="stat-label">Published</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['drafts'] ?? 0 }}</div>
        <div class="stat-label">Drafts</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['urgent'] ?? 0 }}</div>
        <div class="stat-label">Urgent</div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('teacher.announcements.index') }}">
        <div class="filter-grid">
            <div class="filter-group">
                <label>Status</label>
                <select name="status">
                    <option value="">All Status</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Priority</label>
                <select name="priority">
                    <option value="">All Priorities</option>
                    <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>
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
                <label>Search</label>
                <input type="text" name="search" placeholder="Search by title..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn-filter">Apply Filters</button>
            <a href="{{ route('teacher.announcements.index') }}" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

<!-- Announcements Grid -->
<div class="announcements-grid">
    @forelse($announcements as $announcement)
        <div class="announcement-card">
            <!-- Priority Badge -->
            <div class="priority-badge priority-{{ $announcement->priority }}">
                {{ ucfirst($announcement->priority) }}
            </div>
            
            <!-- Announcement Header -->
            <div class="announcement-header">
                <div>
                    <h3 class="announcement-title">{{ $announcement->title }}</h3>
                    <div class="announcement-meta">
                        <span>
                            @if($announcement->target_audience == 'all')
                                👥 Everyone
                            @elseif($announcement->target_audience == 'students')
                                🎓 All Students
                            @elseif($announcement->target_audience == 'teachers')
                                👨‍🏫 All Teachers
                            @elseif($announcement->target_audience == 'specific_course')
                                📚 Specific Course
                            @endif
                        </span>
                        @if($announcement->course)
                            <span class="course-tag">{{ $announcement->course->code }}</span>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Announcement Content -->
            <div class="announcement-content">
                {{ $announcement->content }}
            </div>
            
            <!-- Announcement Footer -->
            <div class="announcement-footer">
                <div class="announcement-date">
                    <span>📅 {{ \Carbon\Carbon::parse($announcement->created_at)->format('M d, Y') }}</span>
                    @if($announcement->published_at)
                        <span>✅ Published {{ \Carbon\Carbon::parse($announcement->published_at)->diffForHumans() }}</span>
                    @endif
                </div>
                
                <div>
                    <span class="status-badge {{ $announcement->published_at ? 'status-published' : 'status-draft' }}">
                        {{ $announcement->published_at ? 'Published' : 'Draft' }}
                    </span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div style="margin-top: 1rem;" class="action-buttons">
                <a href="{{ route('teacher.announcements.show', $announcement) }}" class="btn-view">View</a>
                <a href="{{ route('teacher.announcements.edit', $announcement) }}" class="btn-edit">Edit</a>
                
                @if(!$announcement->published_at)
                    <form method="POST" action="{{ route('teacher.announcements.publish', $announcement) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-publish" onclick="return confirm('Publish this announcement? It will be visible to all targeted users.')">Publish</button>
                    </form>
                @endif
                
                <form method="POST" action="{{ route('teacher.announcements.destroy', $announcement) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ccc" style="margin: 0 auto 1rem;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Announcements Yet</h3>
            <p style="margin-bottom: 1.5rem;">Create your first announcement to communicate with students.</p>
            <a href="{{ route('teacher.announcements.create') }}" class="btn-primary">Create Announcement</a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($announcements->hasPages())
    <div class="pagination">
        {{ $announcements->links() }}
    </div>
@endif
@endsection