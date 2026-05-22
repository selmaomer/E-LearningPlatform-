<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quiz extends Model
{
    use HasFactory;


     protected $fillable = [ 'course_id','lesson_id','passing_score','time_limit','attempts','title','description'];

    public function questions() {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }
      public function attemptsUnlimited(): bool
{
    // If attempts is null or 0, treat as unlimited
    return is_null($this->attempts) || $this->attempts == 0;
}


public function userAttempts($userId)
{
    return $this->attempts()->where('user_id', $userId)->count();
}

public function attemptsByUser($userId)
{
    return $this->attempts()->where('user_id', $userId)->get();
}

public function attempts()
{
    return $this->hasMany(QuizAttempt::class);
}

public function course()
{
    return $this->belongsTo(Course::class);
}




  }
