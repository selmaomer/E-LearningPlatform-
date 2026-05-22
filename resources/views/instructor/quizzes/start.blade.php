@extends('admin.dashboards.layouts.master') 
@section('title', 'Quiz')
@section('admin_content')

<div class="container">
    <h2 class="mb-4">My Quizzes</h2>

    @if($quizzes->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Lesson</th>
                    <th>Course</th>
                    <th>Passing Score</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quizzes as $quiz)
                    <tr>
                        <td>{{ $quiz->lesson->title }}</td>
                        <td>{{ $quiz->lesson->course->title }}</td>
                        <td>{{ $quiz->passing_score }}%</td>
                        <td>
                            <a href="{{ route('instructor.quizzes.edit', $quiz) }}"
                               class="btn btn-sm btn-primary">
                                Edit
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No quizzes found.</p>
    @endif
</div>
@endsection
