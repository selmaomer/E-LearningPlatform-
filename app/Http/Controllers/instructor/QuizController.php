<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Quiz;
use App\Models\Course;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class QuizController extends Controller
{
    // =============================
    // List quizzes for a course
    // =============================
    public function index(Course $course)
    {
        $quizzes = $course->quizzes()
            ->withCount('questions')
            ->get();

        return view('instructor.quizzes.index', compact('course', 'quizzes'));
    }

    // =============================
    // Show create quiz form
    // =============================
    public function create(Course $course)
{
    return view('instructor.quizzes.create', compact('course'));
}

// =============================
// Store quiz
// =============================
public function store(Request $request, Course $course)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'passing_score' => 'required|integer|min:0|max:100',
        'time_limit' => 'nullable|integer|min:0',
        'attempts' => 'required|integer|min:1',
    ]);

    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => $validated['title'],
        'passing_score' => $validated['passing_score'],
        'time_limit' => $validated['time_limit'],
        'attempts' => $validated['attempts'],
    ]);

    return redirect()
        ->route('instructor.courses.quizzes.edit', [$course->id, $quiz->id])
        ->with('success', 'Quiz created successfully!');
}

    // =============================
    // Store MCQ question
    // =============================
    public function storeQuestion(Request $request, Course $course, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_option' => 'required|integer|min:0'
        ]);

        $question = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $validated['question_text'],
            'type' => 'mcq',
            'points' => $validated['points'],
            'order' => $quiz->questions()->count() + 1
        ]);

        foreach ($validated['options'] as $index => $optionText) {
            QuizOption::create([
                'quiz_question_id' => $question->id,
                'text' => $optionText,
                'is_correct' => $index == $validated['correct_option']
            ]);
        }

        return back()->with('success', 'MCQ question added successfully!');
    }

    // =============================
    // Update quiz settings
    // =============================
    public function update(Request $request, Course $course, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:0|max:100',
            'time_limit' => 'nullable|integer|min:0',
            'attempts' => 'required|integer|min:1',
        ]);

        $quiz->update($validated);

        return redirect()
            ->route('instructor.courses.quizzes.edit', [$course->id, $quiz->id])
            ->with('success', 'Quiz updated successfully.');
    }

    // =============================
    // Edit quiz
    // =============================
     public function editQuiz(Course $course, Quiz $quiz)
{
    return view('instructor.quizzes.edit', compact('course','quiz'));
}
  public function editQuestion(Course $course, Quiz $quiz, QuizQuestion $question)
{
    return view('instructor.quizzes.questions.edit', compact('course','quiz','question'));
}



    // =============================
    // Preview quiz
    // =============================
    public function preview(Course $course, Quiz $quiz)
    {
        $quiz->load('questions.options');
    return view('instructor.quizzes.preview', compact('course', 'quiz'));
    }

    // =============================
    // Reorder questions
    // =============================
    public function reorder(Request $request, Course $course, Quiz $quiz)
{
    $request->validate([
        'order' => 'required|array',
    ]);

    foreach ($request->order as $index => $questionId) {
        QuizQuestion::where('id', $questionId)
            ->where('quiz_id', $quiz->id)
            ->update(['order' => $index + 1]);
    }

    return response()->json(['message' => 'Question order updated successfully']);
}

    // =============================
    // Delete quiz 
    // =============================
    public function destroy(Course $course, Quiz $quiz)
    {
        $quiz->questions()->each(function ($question) {
            $question->options()->delete();
            $question->delete();
        });

        $quiz->delete();

        return redirect()
            ->route('instructor.courses.quizzes.index', $course->id)
            ->with('success', 'Quiz deleted successfully!');
    }
   public function updateQuestion(Request $request, $courseId, $quizId, $questionId)
{
    // Validate the request
    $request->validate([
        'question_text' => 'required|string|max:1000',
        'points' => 'required|integer|min:1',
        'options' => 'required|array|min:2', // must have at least 2 options
        'options.*' => 'required|string|max:255', // each option text required
        'correct_option' => 'required|integer|min:0', // must select one correct option
    ], [
        'correct_option.required' => 'You must select one correct option.',
        'options.min' => 'You must have at least 2 options.',
    ]);

    $question = QuizQuestion::findOrFail($questionId);

    // Update question text and points
    $question->question = $request->question_text;
    $question->points = $request->points;
    $question->save();

    // Update options
    $existingOptions = $question->options()->get();
    $submittedOptions = $request->options;

    foreach ($submittedOptions as $index => $text) {
        if (isset($existingOptions[$index])) {
            $option = $existingOptions[$index];
        } else {
            $option = new QuizOption();
            $option->quiz_question_id = $question->id;
        }

        $option->text = $text;
        $option->is_correct = $index == $request->correct_option;
        $option->save();
    }

    // Delete any extra old options if user removed some
    if (count($existingOptions) > count($submittedOptions)) {
        for ($i = count($submittedOptions); $i < count($existingOptions); $i++) {
            $existingOptions[$i]->delete();
        }
    }

    return redirect()
        ->route('instructor.courses.quizzes.edit', [$courseId, $quizId])
        ->with('success', 'Question updated successfully!');
}

    public function destroyquestion(
    Course $course,
    Quiz $quiz,
    QuizQuestion $question
) {
    // Optional safety check (recommended)
    if ($question->quiz_id !== $quiz->id) {
        abort(403);
    }

    // Delete related options first
    $question->options()->delete();

    // Delete the question
    $question->delete();

    return back()->with('success', 'Question deleted successfully!');
}

}
