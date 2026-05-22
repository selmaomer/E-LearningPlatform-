@extends('admin.dashboards.layouts.master')

@section('title', 'Create Quiz')

@section('admin_content')

<h2 class="mb-4">Create Quiz for: {{ $course->title }}</h2>

<form action="{{ route('instructor.courses.quizzes.store', $course->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="title" class="form-label">Quiz Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="passing_score" class="form-label">Passing Score (%)</label>
        <input type="number" name="passing_score" class="form-control" value="70" required>
    </div>

    <div class="mb-3">
        <label for="time_limit" class="form-label">Time Limit (minutes)</label>
        <input type="number" name="time_limit" class="form-control" value="30">
    </div>

    <div class="mb-3">
        <label for="attempts" class="form-label">Attempts Allowed</label>
        <input type="number" name="attempts" class="form-control" value="1">
    </div>

    <button type="submit" class="btn btn-success">Create Quiz</button>
</form>

@endsection
