<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Section;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // List courses
   public function index()
{
    $courses = Course::with(['instructor', 'category'])
        ->withCount(['enrollments as students_count'])
        ->orderBy('title')
        ->paginate(10);

    return view('admin.courses.index', compact('courses'));
}

    // Show create form
    public function create()
    {
        $categories = Category::all();
        $instructors = User::where('role', 'instructor')->get();
        $students = User::where('role', 'student')->get();

        return view('admin.courses.create', compact('categories', 'instructors', 'students'));
    }

    // Store course
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200|unique:courses,title',
            'short_description' => 'required|string|max:200',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'language' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:draft,published',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:0',
            'duration_minutes' => 'required|integer|min:0|max:59',
            'instructor_id' => 'required|exists:users,id',
            'students' => 'nullable|array',
            'students.*' => 'exists:users,id',
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
            $data['thumbnail'] = $file->storeAs('courses', $filename, 'public');
        }

        $data['slug'] = Str::slug($data['title']);
        $course = Course::create($data);

        // Assign students directly
        if (!empty($data['students'])) {
            User::whereIn('id', $data['students'])->update(['enrolled_course_id' => $course->id]);
        }

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully!');
    }
public function edit(Course $course)
{
    $categories = Category::all();
    $instructors = User::where('role', 'instructor')->get();

    return view('admin.courses.edit', compact('course', 'categories', 'instructors'));
}

    
    // Update course
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200|unique:courses,title,' . $course->id,
            'short_description' => 'required|string|max:200',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'language' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:draft,published',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:0',
            'duration_minutes' => 'required|integer|min:0|max:59',
            'instructor_id' => 'required|exists:users,id',
            'students' => 'nullable|array',
            'students.*' => 'exists:users,id',
        ]);

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail && file_exists(storage_path('app/public/' . $course->thumbnail))) {
                unlink(storage_path('app/public/' . $course->thumbnail));
            }
            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
            $data['thumbnail'] = $file->storeAs('courses', $filename, 'public');
        } else {
            $data['thumbnail'] = $course->thumbnail;
        }

        $data['slug'] = Str::slug($data['title']);
        $course->update($data);

        
       
        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
{
    // Delete all enrollments associated with this course
    $course->enrollments()->delete();

    // Optionally delete related content (quizzes, objectives, certificates, sections, lessons)
    $course->quizzes()->delete();
    $course->objectives()->delete();
    $course->certificates()->delete();

    foreach ($course->sections as $section) {
        $section->lessons()->delete();
        $section->delete();
    }

    // Delete the course itself
    $course->delete();

    return back()->with('success', 'Course and all related content deleted successfully!');
}

    // Course Content Page (Sections + Lessons)
    public function content(Course $course)
    {
        $course->load(['sections.lessons']);
        return view('admin.courses.content', compact('course'));
    }

    // Preview course
    public function preview(Course $course)
    {
        $course->load(['sections.lessons']);
        return view('courses.preview', compact('course'));
    }

    // Reorder sections via AJAX
    public function reorderSections(Request $request, Course $course)
    {
        $orders = $request->input('order', []);
        foreach ($orders as $id => $order) {
            $course->sections()->where('id', $id)->update(['order' => $order]);
        }
        return response()->json(['success' => true]);
    }

    // Reorder lessons via AJAX
    public function reorderLessons(Request $request, Section $section)
    {
        $orders = $request->input('order', []);
        foreach ($orders as $id => $order) {
            $section->lessons()->where('id', $id)->update(['order' => $order]);
        }
        return response()->json(['success' => true]);
    }

    // Check if current user is instructor
    protected function isInstructor()
    {
        return Auth::user()->role === 'instructor';
    }
}
