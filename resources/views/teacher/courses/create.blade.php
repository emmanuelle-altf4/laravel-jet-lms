@extends('layouts.teacher')

@section('header', 'Create New Course')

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

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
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
</style>

<div class="form-container">
    @if($errors->any())
        <div class="alert-error">
            <ul style="margin-left: 1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.courses.store') }}">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="code">Course Code *</label>
                <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="e.g., CS101" required>
            </div>
            <div class="form-group">
                <label for="credits">Credits *</label>
                <select id="credits" name="credits" required>
                    <option value="1">1 credit</option>
                    <option value="2">2 credits</option>
                    <option value="3" selected>3 credits</option>
                    <option value="4">4 credits</option>
                    <option value="5">5 credits</option>
                    <option value="6">6 credits</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="name">Course Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Introduction to Programming" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Describe your course...">{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="start_date">Start Date *</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label for="end_date">End Date *</label>
                <input type="date" id="end_date" name="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+4 months'))) }}" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="max_students">Max Students *</label>
                <input type="number" id="max_students" name="max_students" value="{{ old('max_students', 30) }}" min="1" required>
            </div>
            <div class="form-group">
                <label for="room">Room</label>
                <input type="text" id="room" name="room" value="{{ old('room') }}" placeholder="e.g., Room 101">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester">
                    <option value="1st">1st Semester</option>
                    <option value="2nd">2nd Semester</option>
                    <option value="summer">Summer</option>
                </select>
            </div>
            <div class="form-group">
                <label for="academic_year">Academic Year</label>
                <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year', date('Y') . '-' . (date('Y') + 1)) }}" placeholder="e.g., 2024-2025">
            </div>
        </div>

        <div class="form-group">
            <label for="schedule">Schedule (optional)</label>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem;">
                <div>
                    <input type="text" name="schedule[Monday]" placeholder="Monday (e.g., 10:00-12:00)" value="{{ old('schedule.Monday') }}">
                </div>
                <div>
                    <input type="text" name="schedule[Tuesday]" placeholder="Tuesday" value="{{ old('schedule.Tuesday') }}">
                </div>
                <div>
                    <input type="text" name="schedule[Wednesday]" placeholder="Wednesday" value="{{ old('schedule.Wednesday') }}">
                </div>
                <div>
                    <input type="text" name="schedule[Thursday]" placeholder="Thursday" value="{{ old('schedule.Thursday') }}">
                </div>
                <div>
                    <input type="text" name="schedule[Friday]" placeholder="Friday" value="{{ old('schedule.Friday') }}">
                </div>
            </div>
            <small style="color: #666;">Enter time ranges like "10:00-12:00"</small>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-primary">Create Course</button>
            <a href="{{ route('teacher.courses.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection