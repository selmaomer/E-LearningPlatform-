<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function instructorDashboard()
    {
        $user = Auth::user();

        // Paginated courses (10 per page) with aliased average rating
        $courses = Course::where('instructor_id', $user->id)
            ->withCount('enrollments')
            ->withAvg('reviews as avg_rating', 'rating') // <-- alias
            ->latest()
            ->paginate(10);

        // Stats (calculated separately so they are not limited by pagination)
        $allCourses = Course::where('instructor_id', $user->id)
            ->withCount('enrollments')
            ->withAvg('reviews as avg_rating', 'rating') // <-- alias
            ->get();

        $totalCourses = $allCourses->count();
        $totalStudents = $allCourses->sum('enrollments_count');
        $averageRating = $allCourses->avg('avg_rating'); // use aliased field

        return view('instructor.dashboard', compact(
            'courses',
            'totalCourses',
            'totalStudents',
            'averageRating'
        ));
    }
}
