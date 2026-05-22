<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    public function option()
{
    return $this->belongsTo(QuizOption::class);
}

}
