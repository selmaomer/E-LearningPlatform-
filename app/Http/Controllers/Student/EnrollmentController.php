<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    // app/Http/Controllers/Student/EnrollmentController.php


    /**
     * Enroll in a course
     */
  public function store(Course $course)
{
    if (!Auth::check()) {
        return redirect()->route('login')
            ->with('info', 'Please login to enroll');
    }

    $enrollment = Enrollment::firstOrCreate(
        [
            'user_id'   => Auth::id(),
            'course_id' => $course->id
        ],
        [
            'status' => 'active'
        ]
    );

    return redirect()->route('student.courses.show', $course)
        ->with(
            $enrollment->wasRecentlyCreated ? 'success' : 'info',
            $enrollment->wasRecentlyCreated
                ? "Successfully enrolled in {$course->title}!"
                : "You are already enrolled in {$course->title}!"
        );
}


    /**
     * Display My Courses page with tabs
     */
    public function myCourses()
    {
        $enrollments = Enrollment::with(['course.instructor', 'course.lessons'])->where('student_id', Auth::id())->get();

        // Separate tabs
        $inProgress = $enrollments->filter(fn($e) => $e->progress_percentage > 0 && $e->progress_percentage < 100);
        $completed = $enrollments->filter(fn($e) => $e->progress_percentage == 100);
        $all = $enrollments;

        // Add additional info for each enrollment for Blade
        $all->transform(function($enrollment) {
            $course = $enrollment->course;
            $totalLessons = $course->lessons->count();
            $completedLessons = LessonProgress::where('student_id', Auth::id())
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->count();
            
            $lastAccessed = LessonProgress::where('student_id', Auth::id())
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->latest('updated_at')
                ->first()?->updated_at;

            $enrollment->totalLessons = $totalLessons;
            $enrollment->completedLessons = $completedLessons;
            $enrollment->lastAccessed = $lastAccessed;
            $enrollment->certificateAvailable = $enrollment->progress_percentage == 100;

            return $enrollment;
        });

        return view('student.courses', compact(
            'all',
            'inProgress',
            'completed'
        ));
    }
}
