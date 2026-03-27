<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'type',
        'content',
        'file_path',
        'url',
        'order',
        'duration_minutes',
        'is_free',
        'status',
    ];

    protected $casts = [
        'is_free' => 'boolean',
    ];

    /**
     * Get the module that owns the content.
     */
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Get the course through module.
     */
    public function course()
    {
        return $this->hasOneThrough(Course::class, Module::class, 'id', 'id', 'module_id', 'course_id');
    }

    /**
     * Scope to get published content only.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Get human-readable type name.
     */
    public function getTypeNameAttribute()
    {
        return match($this->type) {
            'video' => '🎥 Video',
            'pdf' => '📄 PDF',
            'text' => '📝 Text',
            'quiz' => '❓ Quiz',
            'assignment' => '📋 Assignment',
            'link' => '🔗 Link',
            default => $this->type,
        };
    }

    /**
     * Get icon for content type.
     */
    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'video' => '🎥',
            'pdf' => '📄',
            'text' => '📝',
            'quiz' => '❓',
            'assignment' => '📋',
            'link' => '🔗',
            default => '📁',
        };
    }
}