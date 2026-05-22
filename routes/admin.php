<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

           
        // Sections (nested under courses)
        Route::prefix('courses/{course}')->name('courses.')->group(function () {
            Route::get('sections', [SectionController::class, 'index'])->name('sections.index');
            Route::post('sections', [SectionController::class, 'store'])->name('sections.store');
            Route::put('sections/{section}', [SectionController::class, 'update'])->name('sections.update');
            Route::delete('sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');
        });

        // Lessons (nested under sections)
        Route::prefix('sections/{section}')->name('sections.')->group(function () {
            Route::resource('lessons', LessonController::class);
        });
        ///////////////////////
        // ----------------- Courses -----------------
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // ----------------- Course Content -----------------
    Route::get('courses/{course}/content', [CourseController::class, 'content'])->name('courses.content');

    // Preview course
    Route::get('courses/{course}/preview', [CourseController::class, 'preview'])->name('courses.preview');

    // ----------------- AJAX Reordering -----------------
    Route::post('courses/{course}/sections/reorder', [CourseController::class, 'reorderSections'])->name('sections.reorder');
    Route::post('sections/{section}/lessons/reorder', [CourseController::class, 'reorderLessons'])->name('lessons.reorder');

   Route::prefix('courses/{course}')
    ->name('courses.')
    ->group(function () {

        Route::post('sections', [SectionController::class, 'store'])
            ->name('sections.store');

        Route::put('sections/{section}', [SectionController::class, 'update'])
            ->name('sections.update');

        Route::delete('sections/{section}', [SectionController::class, 'destroy'])
            ->name('sections.destroy');

    });
   
    /////////////////////////////////
    // Sections (nested under courses)
Route::prefix('courses/{course}')->name('courses.')->group(function () {
    Route::get('sections', [SectionController::class, 'index'])->name('sections.index');
    Route::post('sections', [SectionController::class, 'store'])->name('sections.store');

    // ✅ Delete Section
    Route::delete('sections/{section}', [SectionController::class, 'destroy'])
        ->name('sections.destroy');

    Route::put('sections/{section}', [SectionController::class, 'update'])->name('sections.update');

    // Lessons nested under sections
    Route::prefix('sections/{section}')->name('sections.')->group(function () {
        Route::get('lessons', [LessonController::class, 'index'])->name('lessons.index');
        Route::post('lessons', [LessonController::class, 'store'])->name('lessons.store');
        Route::put('lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
        Route::delete('lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');
    });
});
Route::post(
    'admin/courses/{course}/sections/{section}/lessons',
    [LessonController::class, 'store']
)->name('admin.lessons.store');
 Route::resource('users', UserController::class);
 Route::resource('categories', CategoryController::class);
 Route::delete('courses/{course}/sections/{section}', [SectionController::class, 'destroy'])
    ->name('courses.sections.destroy');

 });