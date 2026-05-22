<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'section_id',
        'course_id',
        'type',
        'content',
        'video_url',
        'duration',
        'is_preview'
    ];

    // Relation to course
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // Relation to section
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    // Relation to quiz (one per lesson)
    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    // Relation to lesson progress
    public function progress()
    {
        // Make sure foreign key is 'lesson_id'
        return $this->hasMany(LessonProgress::class, 'lesson_id', 'id');
    }

    // Check if a specific user has completed this lesson
    public function isCompletedBy($userId)
    {
        return $this->progress()
            ->where('user_id', $userId)
            ->where('status', 'completed') // use 'status' column instead of is_completed
            ->exists();
    }
    
}
