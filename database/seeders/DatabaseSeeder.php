<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\student;
use App\Models\Category;
use App\Models\Question;
use App\Models\Enrollment;
use App\Models\instructor;
use App\Models\LessonProgress;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        /**
         *  Admin
         */
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

      
        $instructors = User::factory(3)->create(['role' => 'instructor']);
        $students    = User::factory(10)->create(['role' => 'student']);

        /**
         *  Categories
         */
        $categories = Category::factory(5)->create();

        /**
         *  Courses per Instructor
         */
        $instructors->each(function ($instructor) use ($categories, $students) {

            $courses = Course::factory(2)->create([
                'instructor_id' => $instructor->id,
                'category_id'   => $categories->random()->id,
                'status'        => 'published',
            ]);

            /**
             * 5️⃣ Sections, Lessons, Quizzes
             */
            $courses->each(function ($course) use ($students) {

                $sections = Section::factory(3)->create([
                    'course_id' => $course->id,
                ]);

                $sections->each(function ($section) {

                    // 2 Video Lessons
                    Lesson::factory(2)->create([
                        'section_id' => $section->id,
                        'type' => 'video',
                    ]);

                    // 1 Article Lesson
                    Lesson::factory()->create([
                        'section_id' => $section->id,
                        'type' => 'article',
                    ]);

                    // 1 Quiz Lesson
                    $quizLesson = Lesson::factory()->create([
                        'section_id' => $section->id,
                        'type' => 'quiz',
                    ]);

                    // Quiz
                    $quiz = Quiz::factory()->create([
                        'lesson_id' => $quizLesson->id,
                    ]);

                    // Questions
                    Question::factory(5)->create([
                        'quiz_id' => $quiz->id,
                    ]);
                });

                /**
                 *  Enroll Students
                 */
                $enrolledStudents = $students->random(rand(3, 7));

                $enrolledStudents->each(function ($student) use ($course) {

                    $enrollment = Enrollment::factory()->create([
                        'user_id'   => $student->id,
                        'course_id'=> $course->id,
                    ]);

                    /**
                     *  Lesson Progress
                     */
                    $lessons = Lesson::whereIn(
                        'section_id',
                        $course->sections->pluck('id')
                    )->get();

                    $completedLessons = $lessons->random(rand(1, $lessons->count()));

                    foreach ($completedLessons as $lesson) {
                        LessonProgress::factory()->create([
                            'user_id'   => $student->id,
                            'lesson_id'=> $lesson->id,
                            'completed_at' => now(),
                        ]);
                    }

                    // Update progress %
                    $progress = intval(($completedLessons->count() / $lessons->count()) * 100);
                    $enrollment->update([
                        'progress' => $progress,
                        'status'   => $progress === 100 ? 'completed' : 'active',
                        'completed_at' => $progress === 100 ? now() : null,
                    ]);
                });
            });
        });
    }
}
