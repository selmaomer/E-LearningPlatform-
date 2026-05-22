@extends('admin.dashboards.layouts.master')

@section('title', 'Quiz Result')

@section('admin_content')

<div class="container mt-4">
    <div class="card p-4 shadow text-center">

        <h2 class="mb-3">Quiz Results</h2>

        <h3>
            You scored {{ $attempt->score }} / {{ $attempt->total_points }}
        </h3>

        <h4 class="mb-3">
            {{ $attempt->percentage }}%
        </h4>

        {{-- PASS SECTION --}}
        @if($attempt->passed)

            <span class="badge bg-success fs-5 mb-3">PASSED</span>

            <p>🎉 Congratulations! You successfully passed this quiz.</p>

            <a href="{{ route('student.courses.show', $attempt->quiz->course) }}"
               class="btn btn-success mt-2">
                Continue Learning
            </a>

        {{-- FAIL SECTION --}}
        @else

            <span class="badge bg-danger fs-5 mb-3">FAILED</span>

            <p>Don't give up! Review lessons and try again.</p>

            @php
                $attemptsLimit = $attempt->quiz->attempts_limit ?? 0;
                $remaining = $attemptsLimit
                    ? max($attemptsLimit - $attempt->attempt_number, 0)
                    : 'Unlimited';
            @endphp

            @if($attemptsLimit)
                <p>
                    Attempts Remaining:
                    <strong>{{ $remaining }}</strong>
                </p>
            @endif

            @if($remaining === 'Unlimited' || $remaining > 0)

                <a href="{{ route('student.quizzes.startPage', $attempt->quiz) }}"
                   class="btn btn-warning mt-2">
                    Retake Quiz
                </a>

            @endif

            <a href="{{ route('student.courses.show', $attempt->quiz->course) }}"
               class="btn btn-secondary mt-2">
                Review Lessons
            </a>

        @endif

        {{-- View Answers Section --}}
        <hr class="my-4">

        <h5 class="mb-3">Review Your Answers</h5>

        @foreach($questions as $question)

            @php
                $answer = $answers->where('quiz_question_id', $question->id)->first();
            @endphp

            <div class="text-start mb-3 p-3 border rounded">

                <strong>Q: {{ $question->question }}</strong>

                <ul class="mt-2">

                    @foreach($question->options as $option)

                        <li>
                            @if($answer && $answer->option_id == $option->id)
                                <strong>
                                    {{ $option->option_text }}
                                    @if($option->is_correct)
                                        ✅
                                    @else
                                        ❌
                                    @endif
                                </strong>
                            @else
                                {{ $option->option_text }}
                                @if($option->is_correct)
                                    <span class="text-success">(Correct Answer)</span>
                                @endif
                            @endif
                        </li>

                    @endforeach

                </ul>

            </div>

        @endforeach

    </div>
</div>

@endsection
