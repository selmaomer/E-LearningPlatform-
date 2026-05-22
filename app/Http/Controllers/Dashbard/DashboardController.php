<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'student') {
            // Student statistics
            $enrolledCoursesCount = Enrollment::where('user_id', $user->id)->count();
            $completedCoursesCount = Enrollment::where('user_id', $user->id)->where('completed', 1)->count();
            $coursesInProgress = Enrollment::with('course')
                ->where('user_id', $user->id)
                ->where('completed', 0)
                ->get();

            return view('dashboard.student', compact(
                'user',
                'enrolledCoursesCount',
                'completedCoursesCount',
                'coursesInProgress'
            ));

        } elseif ($user->role === 'instructor') {
            // Instructor statistics
            $totalCourses = Course::where('instructor_id', $user->id)->count();
            $totalStudents = Enrollment::whereIn('course_id', Course::where('instructor_id', $user->id)->pluck('id'))->count();
            $averageRating = Course::where('instructor_id', $user->id)->avg('rating');
            $myCourses = Course::where('instructor_id', $user->id)->withCount('enrollments')->get();

            return view('dashboard.instructor', compact(
                'user',
                'totalCourses',
                'totalStudents',
                'averageRating',
                'myCourses'
            ));

        } elseif ($user->role === 'admin') {
            // Admin statistics
            $totalUsers = User::count();
            $totalCourses = Course::count();
            $totalEnrollments = Enrollment::count();
            $recentUsers = User::latest()->take(10)->get();
            $recentEnrollments = Enrollment::with('user', 'course')->latest()->take(10)->get();

            return view('dashboard.admin', compact(
                'totalUsers',
                'totalCourses',
                'totalEnrollments',
                'recentUsers',
                'recentEnrollments'
            ));
        }

        abort(403, 'Unauthorized');
    }
}
