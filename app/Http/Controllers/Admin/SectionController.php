<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Show all sections for a course
     */
    public function index(Course $course)
    {
        $sections = $course->sections()->orderBy('order')->get();
        return view('admin.courses.sections.index', compact('course', 'sections'));
    }

    /**
     * Store a new section
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $validated['course_id'] = $course->id;

        // Set order as last position
        $lastOrder = $course->sections()->max('order');
        $validated['order'] = $lastOrder ? $lastOrder + 1 : 1;

        Section::create($validated);

        return back()->with('success', 'Section added successfully.');
    }

    /**
     * Update a section
     */
    public function update(Request $request, Course $course, Section $section)
    {
        // Ensure the section belongs to the course
        abort_if($section->course_id !== $course->id, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $section->update($validated);

        return back()->with('success', 'Section updated successfully.');
    }

    /**
     * Delete a section (only if empty)
     */
    public function destroy(Course $course, Section $section)
    {
        // Ensure section belongs to the course
        abort_if($section->course_id !== $course->id, 404);

        if ($section->lessons()->count() > 0) {
            return back()->with('error', 'Cannot delete section with lessons.');
        }

        $section->delete();

        return back()->with('success', 'Section deleted successfully.');
    }
}
