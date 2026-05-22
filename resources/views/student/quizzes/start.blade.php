@extends('admin.dashboards.layouts.master')
@section('title', $quiz->title)

@section('admin_content')
<div class="container mt-4">
    <h2>{{ $quiz->title }}</h2>

    <div class="card p-3 mb-3">
        <h5>Instructions</h5>
        <p>{{ $quiz->instructions }}</p>

        <ul>
            <li>Number of Questions: {{ $quiz->questions->count() }}</li>
            <li>Total Points: {{ $quiz->questions->sum('points') }}</li>
            <li>Time Limit: {{ $quiz->time_limit ?? 'No Limit' }}</li>
            <li>Passing Score: {{ $quiz->passing_score }}%</li>
            <li>Attempts: 
                @if($quiz->attemptsUnlimited())
                    Unlimited
                @else
                    Attempt {{ $quiz->userAttempts(auth()->id()) + 1 }} of {{ $quiz->max_attempts }}
                @endif
            </li>
        </ul>

        @if($quiz->userAttempts(auth()->id()) > 0)
        <h6>Previous Attempts</h6>
        <ul>
            @foreach($quiz->attemptsByUser(auth()->id()) as $attempt)
                <li>Attempt {{ $attempt->attempt_number }} | Score: {{ $attempt->score }} | {{ $attempt->passed ? 'Passed' : 'Failed' }} | {{ $attempt->created_at->format('M d, Y') }}</li>
            @endforeach
        </ul>
        @endif

        @if($quiz->time_limit)
            <div class="alert alert-warning">
                ⚠ You have {{ $quiz->time_limit }} minutes to complete this quiz
            </div>
        @endif

        <a href="{{ route('student.quizzes.take', $quiz->id) }}" class="btn btn-success">Start Quiz</a>
    </div>
</div>
@endsection
