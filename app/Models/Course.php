<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
     protected $fillable = [
         'title','slug','short_description','description',
        'level','language','price','status','category_id','instructor_id', 'duration_hours',
        'duration_minutes','thumbnail'
    ];
    public function instructor()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }

public function courseDetail()
{
    return $this->hasOne(CourseDetail::class);
}


public function objectives()
{
    return $this->hasMany(CourseObjective::class, 'course_id');
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
    
}
public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
   public function reviews()
    {
        return $this->hasMany(Review::class);
    }
  
 
public function averageRating()
{
    return round($this->reviews()->avg('rating'), 1);
}
public function quizzes()
{
    return $this->hasMany(Quiz::class);
}

public function lessons()
{
    return $this->hasManyThrough(Lesson::class, Section::class);
}

public function progressPercentage($userId)
{
    // Get total lessons in this course
    $totalLessons = $this->lessons()->count();

    if ($totalLessons === 0) return 0;

    // Count lessons completed by this user
    $completedLessons = $this->lessons()
        ->whereHas('progress', function ($query) use ($userId) {
            $query->where('user_id', $userId)
                  ->where('status', 'completed'); // use 'status' column
        })
        ->count();

    // Calculate percentage
    return round(($completedLessons / $totalLessons) * 100);
}




}

