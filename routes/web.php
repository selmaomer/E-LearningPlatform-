<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CoursePreviewController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/courses', [HomeController::class, 'courses'])->name('courses.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function () {
   
    Route::post('/login', 'login')->name('login.post');
    Route::get('/register', 'showRegisterForm')->name('register');
    Route::post('/register', 'register')->name('register.post');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/login',  'showLoginForm')->name('login');

Route::get('/courses/{slug}/preview', [CoursePreviewController::class, 'show'])
    ->name('course.preview');

 

    
});
               require __DIR__.('/admin.php');
                require __DIR__.('/student.php');
               require __DIR__.('/instructor.php');
          


