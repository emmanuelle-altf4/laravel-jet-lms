<?php
// app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'credits',
        'teacher_id',
        'semester',
        'academic_year',
        'status',
        'start_date',
        'end_date',
        'max_students',
        'schedule',
        'room',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'schedule' => 'array',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_student', 'course_id', 'user_id')
                    ->withPivot('status', 'enrolled_at', 'grade')
                    ->withTimestamps()
                    ->using(CourseStudent::class); // Add this line
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function enrolledStudents()
    {
        return $this->students()->wherePivot('status', 'enrolled');
    }

    public function getAvailableSeatsAttribute()
    {
        return $this->max_students - $this->enrolledStudents()->count();
    }

    public function isFull()
    {
        return $this->available_seats <= 0;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}