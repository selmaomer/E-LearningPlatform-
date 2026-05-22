<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Section;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Store a new lesson
     */
    public function store(Request $request, Course $course, Section $section)
    {
        // Make sure the section belongs to the course
        abort_if($section->course_id !== $course->id, 404);

        $validated = $request->validate([
            'title'   => 'required|string|max:200',
            'type'    => 'required|in:video,article',
            'content' => 'required|string',
        ]);

        $validated['section_id'] = $section->id;

        // Set the order automatically
        $lastOrder = $section->lessons()->max('order');
        $validated['order'] = $lastOrder ? $lastOrder + 1 : 1;

        Lesson::create($validated);

        return back()->with('success', 'Lesson added successfully.');
    }

    /**
     * Update a lesson
     */
    public function update(Request $request, Course $course, Section $section, Lesson $lesson)
    {
        // Validate ownership
        abort_if($section->course_id !== $course->id || $lesson->section_id !== $section->id, 404);

        $validated = $request->validate([
            'title'   => 'required|string|max:200',
            'type'    => 'required|in:video,article',
            'content' => 'required|string',
        ]);

        $lesson->update($validated);

        return back()->with('success', 'Lesson updated successfully.');
    }

    /**
     * Delete a lesson
     */
    public function destroy(Course $course, Section $section, Lesson $lesson)
    {
        // Validate ownership
        abort_if($section->course_id !== $course->id || $lesson->section_id !== $section->id, 404);

        $lesson->delete();

        return back()->with('success', 'Lesson deleted successfully.');
    }
}
