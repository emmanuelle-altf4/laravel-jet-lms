<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'order',
        'status',
    ];

    /**
     * Get the course that owns the module.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the contents for this module.
     */
    public function contents()
    {
        return $this->hasMany(ModuleContent::class)->orderBy('order');
    }

    /**
     * Get published contents only.
     */
    public function publishedContents()
    {
        return $this->hasMany(ModuleContent::class)
                    ->where('status', 'published')
                    ->orderBy('order');
    }

    /**
     * Scope to get published modules only.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}