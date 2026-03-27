@extends('layouts.teacher')

@section('header', 'Edit Announcement')

@section('content')
<style>
    .form-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        max-width: 800px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        font-weight: 500;
        color: #1e1e1e;
        margin-bottom: 0.5rem;
    }

    input, select, textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: border-color 0.2s;
    }

    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #667eea;
    }

    textarea {
        min-height: 150px;
        resize: vertical;
    }

    .radio-group {
        display: flex;
        gap: 2rem;
        margin-top: 0.5rem;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .radio-option input[type="radio"] {
        width: auto;
    }

    .priority-options {
        display: flex;
        gap: 1.5rem;
        margin-top: 0.5rem;
    }

    .priority-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .priority-option:hover {
        background: #f8f9fa;
    }

    .priority-option input[type="radio"] {
        width: auto;
    }

    .priority-urgent {
        color: #dc2626;
    }

    .priority-high {
        color: #f59e0b;
    }

    .priority-normal {
        color: #3b82f6;
    }

    .priority-low {
        color: #6b7280;
    }

    .course-select {
        margin-top: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-primary {
        background: #667eea;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #5a67d8;
    }

    .btn-secondary {
        background: #f0f0f0;
        color: #1e1e1e;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: 1px solid #e0e0e0;
        text-align: center;
    }

    .btn-secondary:hover {
        background: #e4e4e4;
    }

    .btn-save-draft {
        background: #6b7280;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
    }

    .btn-save-draft:hover {
        background: #4b5563;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }

    .alert-error {
        background: #fee9e9;
        border: 1px solid #f5c2c2;
        color: #b71c1c;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .info-text {
        font-size: 0.75rem;
        color: #666;
        margin-top: 0.25rem;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-left: 1rem;
    }

    .status-published {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .status-draft {
        background: #f0f0f0;
        color: #666;
    }

    @media (max-width: 768px) {
        .radio-group {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .priority-options {
            flex-direction: column;
        }
        
        .btn-group {
            flex-direction: column;
        }
    }
</style>

<div class="form-container">
    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
        <h2 style="font-size: 1.5rem; font-weight: 600;">Edit Announcement</h2>
        <span class="status-badge {{ $announcement->published_at ? 'status-published' : 'status-draft' }}">
            {{ $announcement->published_at ? 'Published' : 'Draft' }}
        </span>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <ul style="margin-left: 1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.announcements.update', $announcement) }}">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="form-group">
            <label for="title">Announcement Title *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" required>
        </div>

        <!-- Content -->
        <div class="form-group">
            <label for="content">Announcement Content *</label>
            <textarea id="content" name="content" required>{{ old('content', $announcement->content) }}</textarea>
        </div>

        <!-- Target Audience -->
        <div class="form-group">
            <label>Target Audience *</label>
            <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="target_audience" value="all" {{ old('target_audience', $announcement->target_audience) == 'all' ? 'checked' : '' }}>
                    <span>Everyone</span>
                </label>
                <label class="radio-option">
                    <input type="radio" name="target_audience" value="students" {{ old('target_audience', $announcement->target_audience) == 'students' ? 'checked' : '' }}>
                    <span>All Students</span>
                </label>
                <label class="radio-option">
                    <input type="radio" name="target_audience" value="specific_course" {{ old('target_audience', $announcement->target_audience) == 'specific_course' ? 'checked' : '' }}>
                    <span>Specific Course</span>
                </label>
            </div>
        </div>

        <!-- Course Selection -->
        <div id="course-select" class="course-select" style="{{ old('target_audience', $announcement->target_audience) == 'specific_course' ? 'display: block;' : 'display: none;' }}">
            <div class="form-group">
                <label for="course_id">Select Course *</label>
                <select id="course_id" name="course_id">
                    <option value="">-- Select a course --</option>
                    @foreach($courses ?? [] as $course)
                        <option value="{{ $course->id }}" {{ old('course_id', $announcement->course_id) == $course->id ? 'selected' : '' }}>
                            {{ $course->name }} ({{ $course->code }})
                        </option>
                    @endforeach
                </select>
                <div class="info-text">This announcement will only be visible to students enrolled in this course.</div>
            </div>
        </div>

        <!-- Priority -->
        <div class="form-group">
            <label>Priority Level *</label>
            <div class="priority-options">
                <label class="priority-option">
                    <input type="radio" name="priority" value="urgent" {{ old('priority', $announcement->priority) == 'urgent' ? 'checked' : '' }}>
                    <span class="priority-urgent">🔴 Urgent</span>
                </label>
                <label class="priority-option">
                    <input type="radio" name="priority" value="high" {{ old('priority', $announcement->priority) == 'high' ? 'checked' : '' }}>
                    <span class="priority-high">🟠 High</span>
                </label>
                <label class="priority-option">
                    <input type="radio" name="priority" value="normal" {{ old('priority', $announcement->priority) == 'normal' ? 'checked' : '' }}>
                    <span class="priority-normal">🔵 Normal</span>
                </label>
                <label class="priority-option">
                    <input type="radio" name="priority" value="low" {{ old('priority', $announcement->priority) == 'low' ? 'checked' : '' }}>
                    <span class="priority-low">⚫ Low</span>
                </label>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="btn-group">
            @if(!$announcement->published_at)
                <button type="submit" name="action" value="publish" class="btn-primary">Publish Announcement</button>
                <button type="submit" name="action" value="draft" class="btn-save-draft">Save as Draft</button>
            @else
                <button type="submit" name="action" value="update" class="btn-primary">Update Announcement</button>
            @endif
            <a href="{{ route('teacher.announcements.show', $announcement) }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    // Show/hide course selection based on target audience
    document.querySelectorAll('input[name="target_audience"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const courseSelect = document.getElementById('course-select');
            if (this.value === 'specific_course') {
                courseSelect.style.display = 'block';
                document.getElementById('course_id').required = true;
            } else {
                courseSelect.style.display = 'none';
                document.getElementById('course_id').required = false;
            }
        });
    });
</script>
@endsection