<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;
     protected $fillable = ['user_id','course_id','progress','status'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id'); // assuming your enrollments table has 'user_id'
    }
  // User relationship
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
   
}
