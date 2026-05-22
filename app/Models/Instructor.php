<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Instructor extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'expertise',
        'experience_years',
        'rating'
    ];

   

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}