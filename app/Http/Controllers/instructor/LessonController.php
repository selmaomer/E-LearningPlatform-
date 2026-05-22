<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        abort_if($course->instructor_id !== Auth::id(), 403);

        $sections = Section::with(['lessons' => function ($q) {
            $q->orderBy('order');
        }])->where('course_id', $course->id)
          ->orderBy('order')
          ->get();

        return view('instructor.lessons.index', compact('course', 'sections'));
    }

    public function create(Course $course)
    {
        abort_if($course->instructor_id !== Auth::id(), 403);

        $sections = Section::where('course_id', $course->id)
                            ->orderBy('order')
                            ->get();

        return view('instructor.lessons.create', compact('course', 'sections'));
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'course_id'  => 'required|exists:courses,id',
        'section_id' => 'required|exists:sections,id',
        'title'      => 'required|string|max:255',
        'type'       => 'required|in:video,quiz,article',
        'is_free'    => 'nullable|boolean',
        'video_url'  => 'nullable|url|max:255',
    ]);

    $course = Course::findOrFail($data['course_id']);
    abort_if($course->instructor_id !== Auth::id(), 403);

    $section = Section::findOrFail($data['section_id']);
    abort_if($section->course_id != $course->id, 403);

    $maxOrder = Lesson::where('section_id', $data['section_id'])->max('order');
    $data['order'] = $maxOrder ? $maxOrder + 1 : 1;

    // ✅ Set course_id before saving
    $data['course_id'] = $section->course_id;

    Lesson::create($data);

    return redirect()
        ->route('instructor.courses.content', $data['course_id'])
        ->with('success', 'Lesson created successfully');
}


    public function edit(Lesson $lesson)
    {
        $this->authorizeLesson($lesson);

        // Use section->course_id to avoid null course_id issue
        $courseId = $lesson->section->course_id;

        $sections = Section::where('course_id', $courseId)
                            ->orderBy('order')
                            ->get();

        return view('instructor.lessons.edit', compact('lesson', 'sections'));
    }

  public function update(Request $request, Lesson $lesson)
{
    $this->authorizeLesson($lesson);

    $data = $request->validate([
        'section_id' => 'required|exists:sections,id',
        'title'      => 'required|string|max:255',
        'type'       => 'required|in:video,quiz',
        'is_free'    => 'nullable|boolean',
        'video_url'  => 'nullable|url|max:255', // <-- added field
    ]);

    $section = Section::findOrFail($data['section_id']);

    // Make sure lesson remains within same course
    abort_if($section->course_id != $lesson->section->course_id, 403);

    $lesson->update([
        'section_id' => $data['section_id'],
        'title'      => $data['title'],
        'type'       => $data['type'],
        'is_free'    => $data['is_free'] ?? 0,
        'course_id'  => $section->course_id,
        'video_url'  => $data['video_url'] ?? null, // <-- save field
    ]);

    return back()->with('success', 'Lesson updated successfully');
}


    public function destroy(Lesson $lesson)
    {
        $this->authorizeLesson($lesson);

        $lesson->delete();

        return back()->with('success', 'Lesson deleted successfully');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'order'      => 'required|array'
        ]);

        foreach ($request->order as $index => $lessonId) {
            Lesson::where('id', $lessonId)
                ->where('section_id', $request->section_id)
                ->update(['order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    private function authorizeLesson(Lesson $lesson)
    {
        // Fix: use section -> course -> instructor
        abort_if(
            $lesson->section->course->instructor_id !== Auth::id(),
            403,
            'Unauthorized'
        );
    }
}
