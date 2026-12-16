<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $fillable = [
        'course_class_id', 'title', 'instructions', 'type', 'due_at', 'grades_published_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'grades_published_at' => 'datetime',
    ];

    public function courseClass(): BelongsTo
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(AssignmentQuestion::class)->orderBy('position');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function isPastDue(): bool
    {
        return now()->greaterThan($this->due_at);
    }

    public function isPublished(): bool
    {
        return $this->grades_published_at !== null;
    }

    public function isLocked(): bool
    {
        return $this->submissions()->exists();
    }
}
