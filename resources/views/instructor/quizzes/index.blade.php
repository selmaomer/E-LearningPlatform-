@extends('admin.dashboards.layouts.master')

@section('title', 'Quizzes for ' . $course->title)

@section('admin_content')
<div class="container-fluid">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quizzes for: {{ $course->title }}</h2>
        <a href="{{ route('instructor.courses.quizzes.create', $course->id) }}" class="btn btn-success">
            + Create Quiz
        </a>
    </div>

    {{-- ================= QUIZZES LIST ================= --}}
    @forelse ($quizzes as $quiz)
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>{{ $quiz->title }}</h5>
                    <small class="text-muted">
                        {{ $quiz->questions_count }} Questions •
                        {{ $quiz->questions->sum('points') ?? 0 }} Points
                        @if($quiz->time_limit)
                            • {{ $quiz->time_limit }} min
                        @endif
                    </small>
                </div>
                <div class="d-flex gap-2">
                    {{-- Edit Quiz --}}
                    <a href="{{ route('instructor.courses.quizzes.edit', [$course->id, $quiz->id]) }}" class="btn btn-primary btn-sm">
                        Edit
                    </a>

                    {{-- Delete Quiz --}}
                    <form method="POST" action="{{ route('instructor.courses.quizzes.destroy', [$course->id, $quiz->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this quiz?')">
                            Delete
                        </button>
                    </form>

                    {{-- Preview Quiz --}}
                    <a href="{{ route('instructor.courses.quizzes.preview', [$quiz->course_id, $quiz->id]) }}" class="btn btn-outline-secondary btn-sm">
                        👁 Preview
                    </a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">No quizzes found for this course.</p>
    @endforelse

</div>
@endsection
