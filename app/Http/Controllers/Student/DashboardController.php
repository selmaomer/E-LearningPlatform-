<?php

namespace App\Http\Controllers\Student;

use App\Models\Enrollment;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
public function studentDashboard()
{
           $user = Auth::user();

        // Paginate enrollments to avoid loading too many courses at once
        $enrolledCourses = Enrollment::with(['course.lessons.progress'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        // Add progress percentage to each enrolled course
        $enrolledCourses->getCollection()->transform(function ($enroll) use ($user) {
            $course = $enroll->course;

            if ($course) {
                $totalLessons = $course->lessons->count();

                if ($totalLessons > 0) {
                    $completedLessons = $course->lessons->filter(function ($lesson) use ($user) {
                        return $lesson->isCompletedBy($user->id);
                    })->count();

                    $enroll->progress = round(($completedLessons / $totalLessons) * 100);
                } else {
                    $enroll->progress = 0;
                }
            } else {
                $enroll->progress = 0;
            }

            return $enroll;
        });

        // Stats
        $enrolledCoursesCount = $enrolledCourses->total();
        $completedCoursesCount = $enrolledCourses->getCollection()->filter(fn($e) => $e->progress == 100)->count();
        $inProgressCoursesCount = $enrolledCoursesCount - $completedCoursesCount;
        $certificatesEarned = 0; // Adjust if you track certificates

        return view('student.dashboard', compact(
            'enrolledCourses',
            'enrolledCoursesCount',
            'completedCoursesCount',
            'inProgressCoursesCount',
            'certificatesEarned'
        ));
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid credentials'
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('student.dashboard'));
    }
}
