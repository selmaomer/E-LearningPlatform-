<?php

namespace App\Http\Controllers;

use App\Models\Course;


class CoursePreviewController extends Controller
{
   
    public function show($slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        return view('courses.preview', compact('course'));
    }
}


