<?php

use App\Models\Course;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Instructor\QuizController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\ProfileController;
use App\Http\Controllers\Instructor\SectionController;
use App\Http\Controllers\Instructor\DashboardController;


Route::prefix('instructor')
    ->name('instructor.')
    ->middleware(['auth', 'role:instructor'])
    ->group(function () {

    // ================= Dashboard =================
    Route::get('/dashboard', [DashboardController::class, 'instructorDashboard'])->name('dashboard');
// ================= section =================
Route::get('/courses/{course}/sections', function (Course $course) {
        return view('instructor.courses.content', compact('course')); // your course content page
    })->name('sections.index');

    // Create section
  

    Route::get('/courses/{course}/sections/create', [SectionController::class, 'create'])
        ->name('courses.sections.create');

    Route::post('/sections', [SectionController::class, 'store'])
        ->name('courses.sections.store');   // <-- this is the route your form need

    // Edit section
    Route::get('/sections/{section}/edit', [SectionController::class, 'edit'])
        ->name('sections.edit');

    // Update section
    
        Route::put('/sections/{section}', [SectionController::class, 'update'])
            ->name('courses.sections.update');

    // Delete section
    Route::delete('/sections/{section}', [SectionController::class, 'destroy'])
        ->name('sections.destroy');

    // AJAX reorder sections
    Route::post('/sections/reorder', [SectionController::class, 'reorder'])
        ->name('sections.reorder');
    // ================= Courses =================
   /* Route::get('/instructor/courses/{course}/lessons/create',
    [LessonController::class, 'create'])->name('instructor.lessons.create');

   // Course list
        Route::get('/courses', [CourseController::class, 'index'])
            ->name('courses.index');

        // STEP 1
        Route::get('/courses/create', [CourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [CourseController::class, 'store'])
            ->name('courses.store');

        // STEP 2 (details)
        Route::get('/courses/{course}/step2', [CourseController::class, 'step2'])
            ->name('courses.step2');

        Route::post('/courses/{course}/step2', [CourseController::class, 'storeStep2'])
            ->name('courses.step2.store');

        // CONTENT MANAGEMENT
        Route::get('/courses/{course}/content', [CourseController::class, 'content'])
            ->name('courses.content');

        // EDIT / UPDATE
        Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [CourseController::class, 'update'])
            ->name('courses.update');

        // DELETE
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
            ->name('courses.destroy');

        // PUBLISH
        Route::post('/courses/{course}/publish', [CourseController::class, 'publish'])
            ->name('courses.publish');*/
    // ================= Sections & Lessons =================
    // Sections
    Route::post('sections/{course}/store', [SectionController::class, 'store'])->name('sections.store');
    Route::patch('sections/{section}/update', [SectionController::class, 'update'])->name('sections.update');
    Route::delete('sections/{section}/destroy', [SectionController::class, 'destroy'])->name('sections.destroy');

    //-----------------------------------------------//
   /*Route::get('/courses/{course}/lessons', [LessonController::class, 'index'])
    ->name('lessons.index');
Route::get('/courses/{course}/lessons', [LessonController::class, 'index'])
    ->name('instructor.lessons.index');

Route::get('/instructor/courses/{course}/lessons/create', [LessonController::class, 'create'])
    ->name('instructor.lessons.create');

  Route::get('/courses/{course}/lessons/create', [LessonController::class, 'create'])
            ->name('courses.lessons.create');   // <-- ADD THIS

Route::post('/courses/{course}/lessons', [LessonController::class, 'store'])
    ->name('lessons.store');*/


Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])
    ->name('lessons.edit');
Route::get('/courses/{course}/lessons', [LessonController::class, 'index'])
            ->name('lessons.index');

        Route::get('/courses/{course}/lessons/create', [LessonController::class, 'create'])
            ->name('lessons.create');

       Route::post('/courses/{course}/lessons', [LessonController::class, 'store'])
    ->name('lessons.store');

Route::put('/lessons/{lesson}', [LessonController::class, 'update'])
    ->name('lessons.update');

Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])
    ->name('lessons.destroy');

Route::post('/lessons/reorder', [LessonController::class, 'reorder'])
    ->name('lessons.reorder');


    // ================= Profile =================
  

        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile.show');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/profile/password', [ProfileController::class, 'showPasswordForm'])
            ->name('profile.password');

        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.password.update');


// ================= Quiz =================


// List quizzes
Route::get('courses/{course}/quizzes', [QuizController::class, 'index'])
    ->name('courses.quizzes.index');

// CREATE 
Route::get('courses/{course}/quizzes/create', [QuizController::class, 'create'])
    ->name('courses.quizzes.create');

// Store quiz
Route::post('courses/{course}/quizzes', [QuizController::class, 'store'])
    ->name('courses.quizzes.store');

// Edit quiz
Route::get('courses/{course}/quizzes/{quiz}/edit', [QuizController::class, 'editQuiz'])
    ->name('courses.quizzes.edit');

// Update quiz
Route::put('courses/{course}/quizzes/{quiz}', [QuizController::class, 'update'])
    ->name('courses.quizzes.update');

// Delete quiz
Route::delete('courses/{course}/quizzes/{quiz}', [QuizController::class, 'destroy'])
    ->name('courses.quizzes.destroy');


// Preview quiz
Route::get('courses/{course}/quizzes/{quiz}/preview', [QuizController::class, 'preview'])
    ->name('courses.quizzes.preview');
    Route::post(
    'courses/{course}/quizzes/{quiz}/questions/reorder',
    [QuizController::class, 'reorder']
)->name('courses.quizzes.reorder');


// ================= Quiz Questions =================

// Store question
Route::post(
    'courses/{course}/quizzes/{quiz}/questions',
    [QuizController::class, 'storeQuestion']
)->name('courses.quizzes.questions.store');

// Reorder questions
Route::post(
    'courses/{course}/quizzes/{quiz}/questions/reorder',
    [QuizController::class, 'reorder']
)->name('courses.quizzes.questions.reorder');

// Edit question
Route::get(
    'courses/{course}/quizzes/{quiz}/questions/{question}/edit',
    [QuizController::class, 'editQuestion']
)->name('courses.quizzes.questions.edit');

// Delete question
Route::delete(
    'courses/{course}/quizzes/{quiz}/questions/{question}',
    [QuizController::class, 'destroyQuestion']
)->name('courses.quizzes.questions.destroy');
//question:
    Route::put('{course}/quizzes/{quiz}/questions/{question}', [QuizController::class, 'updateQuestion'])
        ->name('courses.quizzes.questions.update');


// ================= courses =================


// List courses
        Route::get('courses', [CourseController::class, 'index'])
            ->name('courses.index');

        // Create form
        Route::get('courses/create', [CourseController::class, 'create'])
            ->name('courses.create');

        // Store course
        Route::post('courses', [CourseController::class, 'store'])
            ->name('courses.store');

        // Show (redirect to content)
        Route::get('courses/{course}', [CourseController::class, 'show'])
            ->name('courses.show');

        // Content management page
        Route::get('courses/{course}/content', [CourseController::class, 'content'])
            ->name('courses.content');

        // Edit form
        Route::get('courses/{course}/edit', [CourseController::class, 'edit'])
            ->name('courses.edit');

        // Update course
        Route::put('courses/{course}', [CourseController::class, 'update'])
            ->name('courses.update');

        Route::patch('courses/{course}', [CourseController::class, 'update']);

        // Delete course
        Route::delete('courses/{course}', [CourseController::class, 'destroy'])
            ->name('courses.destroy');

        // Publish course
        Route::post('courses/{course}/publish', [CourseController::class, 'publish'])
            ->name('courses.publish');
});




    




  




