@extends('admin.dashboards.layouts.master')
@section('title', 'My Quizzes')
@section('admin_content')

<div class="container my-5">
    <h2 class="mb-4">My Quizzes</h2>

    @if($courses->isEmpty())
        <p>You are not enrolled in any courses yet.</p>
    @else
        @foreach($courses as $course)
            @if($course->quizzes->isNotEmpty())
                <div class="mb-4">
                    <h4>{{ $course->title }}</h4>

                    <div class="list-group">
                        @foreach($course->quizzes as $quiz)
                            <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <div>
                                    <h5 class="mb-1">{{ $quiz->title }}</h5>
                                    <small>
                                        Questions: {{ $quiz->questions->count() }} |
                                        Time Limit: {{ $quiz->time_limit ?? 'No limit' }} mins |
                                        Passing Score: {{ $quiz->passing_score }}%
                                    </small>
                                </div>
                                <div class="mt-2 mt-md-0">
                                    <a href="{{ route('student.quizzes.startPage', $quiz) }}" class="btn btn-warning">
                                        Start Quiz
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    @endif
</div>

@endsection
