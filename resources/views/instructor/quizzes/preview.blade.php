@extends('admin.dashboards.layouts.master')

@section('title', 'Quiz Preview')

@section('admin_content')
<div class="container">
    <h2>Quiz Preview</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h4>{{ $quiz->title }}</h4>

            <p><strong>Course:</strong> {{ $course->title }}</p>
            <p><strong>Passing Score:</strong> {{ $quiz->passing_score }}%</p>
            <p><strong>Time Limit:</strong> {{ $quiz->time_limit }} minutes</p>
            <p><strong>Attempts Allowed:</strong> {{ $quiz->attempts }}</p>
        </div>
    </div>

    <h4>Questions</h4>

    @forelse($quiz->questions as $question)
        <div class="card mb-3">
            <div class="card-body">
                <strong>Q{{ $loop->iteration }}:</strong>
                {{ $question->question }}

                <ul class="mt-2">
                    @foreach($question->options as $option)
                        <li>
                            {{ $option->option_text }}
                            @if($option->is_correct)
                                <span class="badge bg-success">Correct</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @empty
        <p>No questions added yet.</p>
    @endforelse

    <a href="{{ route('instructor.courses.quizzes.edit', [$course->id, $quiz->id]) }}"
       class="btn btn-secondary mt-3">
        Back to Edit Quiz
    </a>
</div>
@endsection
