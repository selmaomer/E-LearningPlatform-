<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningController extends Controller
{
   

    public function index(Course $course)
{
    $userId = Auth::id();

    // Ensure student is enrolled
    $enrolled = Enrollment::where('course_id', $course->id)
                          ->where('user_id', $userId)
                          ->exists();

    if (!$enrolled) {
        abort(403, 'You are not enrolled in this course.');
    }

    // Load sections and lessons
    $course->load(['sections.lessons' => function ($query) {
        $query->orderBy('order');
    }]);

    // Get first lesson
    $firstLesson = $course->sections
                          ->flatMap->lessons
                          ->sortBy('order')
                          ->first();

    if (!$firstLesson) {
        return redirect()->route('student.courses.show', $course)
                         ->with('error', 'No lessons available in this course.');
    }

    // Check if already completed
    $completed = LessonProgress::where('user_id', $userId)
                               ->where('lesson_id', $firstLesson->id)
                               ->where('status', 'completed')
                               ->exists();

    // Render the same view as 'show', but with the first lesson
    return view('student.learning.show', [
        'course'    => $course,
        'lesson'    => $firstLesson,
        'completed' => $completed
    ]);
}


    // Show the lesson page
    public function show(Course $course, Lesson $lesson)
    {
        $userId = Auth::id();

        // Ensure student is enrolled
        Enrollment::where('course_id', $course->id)
                  ->where('user_id', $userId)
                  ->firstOrFail();

        // Determine lesson's course_id (fallback if null)
        $lessonCourseId = $lesson->course_id ?? $course->id;

        // Ensure lesson belongs to this course
        if ($lessonCourseId !== $course->id) {
            abort(404);
        }

        // Check if already completed
        $completed = LessonProgress::where('user_id', $userId)
                                   ->where('lesson_id', $lesson->id)
                                   ->where('status', 'completed')
                                   ->exists();

        return view('student.learning.show', compact('course', 'lesson', 'completed'));
    }

    // Mark lesson as complete
    public function completeLesson(Request $request, Course $course, Lesson $lesson)
    {
        $userId = Auth::id();

        // Ensure student is enrolled
        Enrollment::where('course_id', $course->id)
                  ->where('user_id', $userId)
                  ->firstOrFail();

        $lessonCourseId = $lesson->course_id ?? $course->id;

        if ($lessonCourseId !== $course->id) {
            return response()->json(['message' => 'Invalid lesson.'], 404);
        }

        // Save lesson progress
        LessonProgress::updateOrCreate(
    [
        'user_id'   => $userId,
        'lesson_id' => $lesson->id,
    ],
    [
        'status'       => 'completed',
        'completed_at' => now(),
        // remove 'course_id'
    ]
);


        return response()->json(['message' => 'Lesson marked as complete!']);
    }
}
