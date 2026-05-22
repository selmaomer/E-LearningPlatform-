<?php
 namespace App\Providers;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Support\Facades\Route;
  use Illuminate\Pagination\Paginator;
 use Illuminate\Support\ServiceProvider;
 
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Paginator::useBootstrap();
         Route::model('course', Course::class);
    Route::model('section', Section::class);
 
    }
}
