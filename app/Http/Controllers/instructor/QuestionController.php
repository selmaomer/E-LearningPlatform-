<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class QuestionController extends Controller
{
 public function store(Request $request, Section $section)
    {
        $request->validate([
            'title' => 'required|max:255',
            'type' => 'required|in:video,article',
            'duration' => 'nullable|numeric|min:0',
            'is_preview' => 'nullable|boolean',
        ]);

        $order = $section->lessons()->count() + 1;

        $section->lessons()->create([
            'title' => $request->title,
            'type' => $request->type,
            'content' => $request->content ?? null,
            'video_url' => $request->video_url ?? null,
            'duration' => $request->duration ?? null,
            'is_preview' => $request->has('is_preview'),
            'order' => $order,
        ]);

        return back()->with('success', 'Lesson added!');
    }

    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|max:255',
            'type' => 'required|in:video,article',
            'duration' => 'nullable|numeric|min:0',
            'is_preview' => 'nullable|boolean',
        ]);

        $lesson->update([
            'title' => $request->title,
            'type' => $request->type,
            'content' => $request->content ?? null,
            'video_url' => $request->video_url ?? null,
            'duration' => $request->duration ?? null,
            'is_preview' => $request->has('is_preview'),
        ]);

        return back()->with('success', 'Lesson updated!');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return back()->with('success', 'Lesson deleted!');
    }
}