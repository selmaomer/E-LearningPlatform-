<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
   public function store(Request $request, Course $course)
{
   
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|min:50|max:500'
        ]);

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $course->reviews()->create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Review submitted successfully');
    }

}
