<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    
    // Browse Courses Page
    public function index(Request $request)
    {
        $query = Course::withCount('enrollments')
            ->withAvg('reviews', 'rating')
            ->with('instructor', 'category')
            ->where('status', 'published');

        // Filters
        if ($request->category) {
            $query->whereIn('category_id', $request->category);
        }

        if ($request->difficulty) {
            $query->whereIn('difficulty', $request->difficulty);
        }

        if ($request->free) {
            $query->where('price', 0);
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhereHas('instructor', fn($i) =>
                      $i->where('name', 'like', "%{$request->search}%")
                  );
            });
        }

        // Sorting
        match ($request->sort) {
            'popular' => $query->orderByDesc('enrollments_count'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $courses = $query->paginate(12);

        // Add total duration for each course
        $courses->getCollection()->transform(function ($course) {
            $course->total_duration = $course->sections->sum(fn($s) => $s->lessons->sum('duration'));
            return $course;
        });

        return view('student.courses.index', [
            'courses' => $courses,
            'categories' => Category::all()
        ]);
    }

    // Course Details Page
    public function show(Course $course)
    {
        $course->load([
            'sections.lessons',
            'instructor',
            'reviews.user'
        ]);

        // Total duration
        $course->total_duration = $course->sections->sum(fn($s) => $s->lessons->sum('duration'));

        // Check if the current student is enrolled
        $course->is_enrolled = Auth::check() 
            ? $course->enrollments()->where('user_id', Auth::id())->exists() 
            : false;

        // Add preview info for lessons (lock/play)
        $course->sections->each(function ($section) use ($course) {
            $section->lessons->each(function ($lesson) use ($course) {
                $lesson->can_preview = $lesson->is_preview || $course->is_enrolled;
            });
        });

        return view('student.courses.show', compact('course'));
    }
    public function preview($slug)
{
    $course = Course::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    $course->load(['sections.lessons', 'instructor']);

    // Total duration
    $course->total_duration = $course->sections->sum(fn($s) => $s->lessons->sum('duration'));

    return view('student.courses.preview', compact('course'));
}
}
