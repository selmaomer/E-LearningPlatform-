<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizOption extends Model
{
  public function question()
    {
        return $this->belongsTo(QuizQuestion::class,'quiz_question_id');
    }
    protected $fillable = [
        'quiz_question_id', 
        'text',             
        'is_correct'        
    ];

}
