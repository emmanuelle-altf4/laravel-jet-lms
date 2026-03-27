<?php
// app/Models/Assessment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'type',
        'total_marks',
        'passing_marks',
        'weight',
        'start_date',
        'end_date',
        'duration_minutes',
        'instructions',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    const TYPES = [
        'quiz' => 'Quiz',
        'assignment' => 'Assignment',
        'midterm' => 'Midterm Exam',
        'final' => 'Final Exam',
        'project' => 'Project',
    ];

    const STATUSES = [
        'draft' => 'Draft',
        'published' => 'Published',
        'ongoing' => 'Ongoing',
        'completed' => 'Completed',
        'graded' => 'Graded',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssessmentSubmission::class);
    }

    public function getStudentSubmission($studentId)
    {
        return $this->submissions()->where('student_id', $studentId)->first();
    }

    public function hasStudentSubmitted($studentId)
    {
        return $this->submissions()->where('student_id', $studentId)->exists();
    }

    public function getSubmissionCountAttribute()
    {
        return $this->submissions()->count();
    }

    public function getGradedCountAttribute()
    {
        return $this->submissions()->whereNotNull('marks_obtained')->count();
    }

    public function isAvailable()
    {
        $now = now();
        return $this->status === 'published' && 
               $now >= $this->start_date && 
               $now <= $this->end_date;
    }
}