<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'bio', 'phone', 'profile_picture'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Courses created by this user (as instructor)
    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // Enrollments if you have an enrollments table
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id'); // student enrollments
    }
public function lessons()
{
    return $this->belongsToMany(Lesson::class, 'lesson_user')
                ->withPivot('status')
                ->withTimestamps();
}

    // Role helpers
    public function isStudent() { return $this->role === 'student'; }
    public function isInstructor() { return $this->role === 'instructor'; }
    public function isAdmin() { return $this->role === 'admin'; }

    


public function students()
{
    return $this->hasManyThrough(
       User::class,
      Enrollment::class,
        'course_id',   // Foreign key on enrollments table
        'id',          // Foreign key on users table
        'id',          // Local key on courses table
        'student_id'   // Local key on enrollments table
    );
}
}
