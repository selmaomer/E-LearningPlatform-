<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\QuizController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\ReviewController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\LearningController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\EnrollmentController;


Route::middleware(['auth','role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // ================= Dashboards =================
        Route::get('dashboard', [DashboardController::class, 'studentDashboard'])->name('dashboard');

        // ================= Profile =================
        Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('profile/password', [ProfileController::class, 'showPasswordForm'])->name('profile.password');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

        // ================= Courses & Enrollment =================
        Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
        Route::post('courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');

        
    

// ================= Learning =================

// Course learning overview
Route::get('courses/{course}/learning', [LearningController::class, 'index'])
    ->name('learning.index');

// View specific lesson
Route::get('courses/{course}/learning/{lesson}', [LearningController::class, 'show'])
    ->name('learning.show');

// Complete lesson (AJAX)
Route::post('courses/{course}/learning/{lesson}/complete', [LearningController::class, 'completeLesson'])
    ->name('learning.complete');

    // ================= Quizzes =================
      

    // Quiz list
    Route::get('quizzes', [QuizController::class, 'index'])->name('quizzes.index');

    // Start quiz page
Route::get('quiz/{quiz}/start', [QuizController::class, 'startPage'])
    ->name('quizzes.startPage');

    // Start quiz action
    Route::post('quiz/{quiz}/start', [QuizController::class, 'startQuiz'])->name('quizzes.start');

    // Take quiz page
    Route::get('quiz/{attempt}/take', [QuizController::class, 'takeQuiz'])->name('quizzes.take');

    // Submit quiz
    Route::post('quiz/{attempt}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');

    // Result page
    Route::get('quiz/{attempt}/result', [QuizController::class, 'result'])->name('quizzes.result');


    //===========================Reviews=================
    
    Route::post('/course/{course}/review', [ReviewController::class, 'store'])->name('review.store'); 
    Route::get('/course/{course}/review/edit', [ReviewController::class, 'edit'])->name('review.edit'); 
    Route::put('/course/{course}/review', [ReviewController::class, 'update'])->name('review.update'); 
    Route::delete('/course/{course}/review', [ReviewController::class, 'destroy'])->name('review.destroy'); 
    });
