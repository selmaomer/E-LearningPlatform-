<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;



class LessonProgressController extends Controller
{
   private function updateCourseProgress($userId, $courseId)
{
    $totalLessons = Lesson::whereHas('section', function ($q) use ($courseId) {
        $q->where('course_id', $courseId);
    })->count();

    $completedLessons = LessonProgress::where('user_id', $userId)
        ->whereIn('lesson_id', function ($query) use ($courseId) {
            $query->select('lessons.id')
                  ->from('lessons')
                  ->join('sections', 'lessons.section_id', '=', 'sections.id')
                  ->where('sections.course_id', $courseId);
        })
        ->count();

    $progress = $totalLessons > 0
        ? round(($completedLessons / $totalLessons) * 100)
        : 0;
Enrollment::where('user_id', $userId)
        ->where('course_id', $courseId)
        ->update(['progress' => $progress]);
}

}
