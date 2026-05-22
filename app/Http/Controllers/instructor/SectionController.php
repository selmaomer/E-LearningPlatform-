<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    /**
     * Add new section form (inside course content page)
     */
    public function create(Course $course)
    {
        // Ensure instructor owns the course
        abort_if($course->instructor_id !== Auth::id(), 403);

        return view('instructor.courses.sections.create', compact('course'));
    }

    /**
     * Store new section
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Check if instructor owns the course
        $course = Course::findOrFail($data['course_id']);
        abort_if($course->instructor_id !== Auth::id(), 403);

        // Auto-generate order based on existing sections
        $data['order'] = Section::where('course_id', $data['course_id'])->max('order') + 1;

        Section::create($data);

        return redirect()->route('instructor.courses.content', $data['course_id'])
            ->with('success', 'Section added successfully.');
    }

    /**
     * Show edit section form
     */
    public function edit(Section $section)
    {
        $this->authorizeSection($section);

        return view('instructor.courses.sections.edit', compact('section'));
    }

    /**
     * Update section
     */
    public function update(Request $request, Section $section)
    {
        $this->authorizeSection($section);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $section->update($data);

        return back()->with('success', 'Section updated successfully.');
    }

    /**
     * Delete section
     */
    public function destroy(Course $course, Section $section)
{
    // Ensure the section belongs to this course
    abort_if($section->course_id !== $course->id, 404);

    if ($section->lessons()->count() > 0) {
        return back()->with('error', 'Cannot delete section with lessons.');
    }

    $section->delete();

    return back()->with('success', 'Section deleted.');
}


    /**
     * AJAX reorder sections inside course
     */
    public function reorder(Request $request)
{
    $request->validate([
        'section_id' => 'required|exists:sections,id',
        'direction' => 'required|in:up,down',
    ]);

    $section = Section::findOrFail($request->section_id);
    $courseId = $section->course_id;

    // Ensure instructor owns the course
    abort_if($section->course->instructor_id !== Auth::id(), 403);

    if ($request->direction === 'up') {
        // Swap with previous section
        $previous = Section::where('course_id', $courseId)
            ->where('order', '<', $section->order)
            ->orderBy('order', 'desc')
            ->first();

        if ($previous) {
            $temp = $section->order;
            $section->order = $previous->order;
            $previous->order = $temp;
            $section->save();
            $previous->save();
        }
    } else {
        // Swap with next section
        $next = Section::where('course_id', $courseId)
            ->where('order', '>', $section->order)
            ->orderBy('order', 'asc')
            ->first();

        if ($next) {
            $temp = $section->order;
            $section->order = $next->order;
            $next->order = $temp;
            $section->save();
            $next->save();
        }
    }

    return redirect()->back()->with('success', 'Section reordered successfully.');
}

    /**
     * Authorization helper
     */
    private function authorizeSection(Section $section)
    {
        abort_if($section->course->instructor_id !== Auth::id(), 403, 'Unauthorized');
    }
}
