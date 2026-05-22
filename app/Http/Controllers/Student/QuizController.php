<?php

namespace App\Http\Controllers\Student;

use App\Models\Quiz;
use App\Models\Course;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // ================= QUIZ LIST =================
    public function index()
    {
        $studentId = Auth::id();

        $courses = Course::whereHas('enrollments', function ($q) use ($studentId) {
            $q->where('user_id', $studentId);
        })
        ->with('quizzes')
        ->get();

        return view('student.quizzes.index', compact('courses'));
    }

    // ================= START PAGE =================

public function startPage(Quiz $quiz, Request $request)
{
    $user = $request->user(); // gets the currently authenticated user

    if (!$user) {
        abort(403, 'Unauthorized');
    }

    $userId = $user->id;

    // Count completed attempts
    $completedAttempts = QuizAttempt::where('quiz_id', $quiz->id)
        ->where('user_id', $userId)
        ->whereNotNull('completed_at')
        ->count();

    $attemptNumber = $completedAttempts + 1;

    return view('student.quizzes.start', compact('quiz', 'completedAttempts', 'attemptNumber'));
}


    // ================= START QUIZ =================
   public function startQuiz(Quiz $quiz, int $userId)
{
    // Prevent multiple active attempts
    $existingAttempt = QuizAttempt::where('quiz_id', $quiz->id)
        ->where('user_id', $userId)
        ->whereNull('completed_at') // in-progress attempt
        ->first();

    if ($existingAttempt) {
        return redirect()->route('student.quizzes.take', $existingAttempt);
    }

    // Count completed attempts
    $completedAttempts = QuizAttempt::where('quiz_id', $quiz->id)
        ->where('user_id', $userId)
        ->whereNotNull('completed_at') // only finished attempts
        ->count();

    // Check attempts limit
    if ($quiz->attempts_limit && $completedAttempts >= $quiz->attempts_limit) {
        return back()->with('error', 'No attempts remaining');
    }

    // Create a new attempt
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'user_id' => $userId,
        'attempt_number' => $completedAttempts + 1,
        'started_at' => now(),
    ]);

    return redirect()->route('student.quizzes.take', $attempt);
}

    // ================= TAKE QUIZ =================
    public function takeQuiz(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attempt->status === 'completed') {
            return redirect()->route('student.quizzes.result', $attempt);
        }

        $quiz = $attempt->quiz->load('questions.options');

        return view('student.quizzes.take', compact('quiz', 'attempt'));
    }

    // ================= AUTO SAVE ANSWER (AJAX) =================
    public function saveAnswer(Request $request)
    {
        QuizAnswer::updateOrCreate(
            [
                'quiz_attempt_id' => $request->attempt_id,
                'quiz_question_id' => $request->question_id,
            ],
            [
                'option_id' => $request->option_id
            ]
        );

        return response()->json(['success' => true]);
    }

    // ================= SUBMIT QUIZ =================
   
public function submit(Quiz $quiz, QuizAttempt $attempt)
{
    $user = request()->user();
    if ($attempt->user_id !== $user->id) {
        abort(403, 'Unauthorized');
    }

    $totalPoints = $quiz->questions->sum('points') ?? 0;
    $earnedPoints = 0;

    foreach ($quiz->questions as $question) {
        $answer = $attempt->answers()->where('question_id', $question->id)->first();
        if ($answer && $answer->is_correct) {
            $earnedPoints += $question->points ?? 1; // default 1 if points missing
        }
    }

    $percentage = $totalPoints > 0
        ? round(($earnedPoints / $totalPoints) * 100, 2)
        : 0;

    $attempt->update([
        'score' => $earnedPoints,
        'total_points' => $totalPoints,
        'percentage' => $percentage,
        'passed' => $totalPoints > 0 ? $percentage >= $quiz->passing_score : false,
        'time_taken' => now()->diffInSeconds($attempt->started_at),
        'completed_at' => now(),
    ]);

    return redirect()->route('student.quizzes.result', $attempt);
}

    // ================= RESULT PAGE =================
    public function result(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        $quiz = $attempt->quiz;
        $questions = $quiz->questions;
        $answers = $attempt->answers()->with('option')->get();

        return view('student.quizzes.result', compact('attempt', 'quiz', 'questions', 'answers'));
    }
}
