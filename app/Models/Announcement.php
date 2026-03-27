<?php
// app/Models/Announcement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'author_id',
        'target_audience',
        'course_id',
        'priority',
        'attachments',
        'published_at',
        'expires_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'attachments' => 'array',
    ];

    const PRIORITIES = [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    const AUDIENCES = [
        'all' => 'Everyone',
        'students' => 'All Students',
        'teachers' => 'All Teachers',
        'specific_course' => 'Specific Course',
    ];

    // Relationships
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now())
                     ->where(function($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     });
    }

    public function scopeForUser($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function($q) use ($user) {
            $q->where('target_audience', 'all')
              ->orWhere('target_audience', $user->role === 'student' ? 'students' : 'teachers')
              ->orWhere(function($subQ) use ($user) {
                  if ($user->isStudent()) {
                      $subQ->where('target_audience', 'specific_course')
                           ->whereIn('course_id', $user->enrolledCourses()->pluck('courses.id'));
                  }
              });
        });
    }

    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    // Accessors
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'urgent' => 'danger',
            'high' => 'warning',
            'normal' => 'info',
            'low' => 'secondary',
            default => 'primary',
        };
    }

    public function getIsPublishedAttribute()
    {
        return !is_null($this->published_at) && $this->published_at <= now();
    }

    public function getIsExpiredAttribute()
    {
        return !is_null($this->expires_at) && $this->expires_at < now();
    }

    public function getStatusAttribute()
    {
        if ($this->is_expired) {
            return 'Expired';
        }
        if (!$this->is_published) {
            return 'Draft';
        }
        return 'Published';
    }

    public function getFormattedTargetAudienceAttribute()
    {
        if ($this->target_audience === 'specific_course' && $this->course) {
            return 'Course: ' . $this->course->name;
        }
        return self::AUDIENCES[$this->target_audience] ?? $this->target_audience;
    }
}