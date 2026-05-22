<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;

class DashboardController extends Controller
{
 
    public function index()
    {
        // Basic stats
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();

        // Total revenue (sum of course prices for enrollments)
        $totalRevenue = Enrollment::join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.price');

        // Latest 10 users
        $recentUsers = User::latest()->take(10)->get();

        // Latest 10 enrollments with user & course info
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->take(10)
            ->get();

        // Calculate progress per enrollment
        foreach ($recentEnrollments as $enroll) {
            // Get all lessons for this course
            $lessonIds = Lesson::where('course_id', $enroll->course_id)->pluck('id');
            $totalLessons = $lessonIds->count();

            if ($totalLessons > 0) {
                // Count completed lessons by this user
                $completedLessons = LessonProgress::where('user_id', $enroll->user_id)
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('status', 'completed') // make sure this matches DB
                    ->count();

                // Calculate percentage progress
                $enroll->progress = round(($completedLessons / $totalLessons) * 100);
            } else {
                $enroll->progress = 0;
            }
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCourses',
            'totalEnrollments',
            'totalRevenue',
            'recentUsers',
            'recentEnrollments'
        ));
    }
}