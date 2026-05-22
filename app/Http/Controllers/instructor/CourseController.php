<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
   public function index()
{
    $courses = Course::with(['category'])
                     ->withCount('students')   // counts enrolled students
                     ->where('instructor_id', Auth::id())
                     ->latest()
                     ->paginate(10);

    return view('instructor.courses.index', compact('courses'));
}
    // Show create form
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('instructor.courses.create', compact('categories'));
    }

    // Store course
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:200','unique:courses,title'],
            'short_description' => ['required','string','max:200'],
            'description' => ['required','string'],
            'category_id' => ['required','exists:categories,id'],
            'level' => ['required', Rule::in(['beginner','intermediate','advanced'])],
            'language' => ['nullable','string'],
            'thumbnail' => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
            'status' => ['required', Rule::in(['draft','published'])],
            'price' => ['required','numeric','min:0'],
            'duration_hours' => ['required','integer','min:0'],
            'duration_minutes' => ['required','integer','min:0','max:59'],
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
            $data['thumbnail'] = $file->storeAs('courses', $filename, 'public');
        } else {
            $data['thumbnail'] = null;
        }

        $data['slug'] = Str::slug($data['title']);
        $data['language'] ??= 'English';
        $data['instructor_id'] = Auth::id();

        $course = Course::create($data);

        return redirect()->route('instructor.courses.content', $course->id)
                         ->with('success', 'Course created successfully!');
    }
// Content management
    public function content(Course $course)
    {
        $this->authorizeCourse($course);
        return view('instructor.courses.content', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        $this->authorizeCourse($course);
        $categories = Category::orderBy('name')->get();
        return view('instructor.courses.edit', compact('course','categories'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'title' => ['required','string','max:200', Rule::unique('courses')->ignore($course->id)],
            'short_description' => ['required','string','max:200'],
            'description' => ['required','string'],
            'category_id' => ['required','exists:categories,id'],
            'level' => ['required', Rule::in(['beginner','intermediate','advanced'])],
            'language' => ['required','string'],
            'price' => ['required','numeric','min:0'],
            'status' => ['required', Rule::in(['draft','published'])],
            'duration_hours' => ['required','integer','min:0'],
            'duration_minutes' => ['required','integer','min:0','max:59'],
            'thumbnail' => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        // Ensure lessons exist before publishing
        if ($data['status'] === 'published' && $course->lessons()->count() === 0) {
            return back()->withErrors(['status' => 'Add at least one lesson before publishing.']);
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail && file_exists(storage_path('app/public/' . $course->thumbnail))) {
                unlink(storage_path('app/public/' . $course->thumbnail)); // delete old
            }
            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
            $data['thumbnail'] = $file->storeAs('courses', $filename, 'public');
        } else {
            $data['thumbnail'] = $course->thumbnail; // keep old
        }

        $data['slug'] = Str::slug($data['title']);
        $course->update($data);

        return redirect()->route('instructor.courses.index')
                         ->with('success','Course updated successfully!');
    }

    // Authorization
    private function authorizeCourse(Course $course)
    {
        if ($course->instructor_id !== Auth::id()) abort(403);
    }
}
