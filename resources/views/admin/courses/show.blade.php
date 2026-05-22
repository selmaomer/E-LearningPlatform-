@extends('admin.dashboards.layouts.master')

@section('admin_content')
<div class="container">
    <h1>{{ $course->title }}</h1>
    <p>{{ $course->short_description }}</p>

    <h3>Sections</h3>
    <ul>
        @foreach($course->sections as $section)
            <li>{{ $section->title }}
                <ul>
                    @foreach($section->lessons as $lesson)
                        <li>{{ $lesson->title }}</li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>

    <h3>Quizzes</h3>
    <ul>
        @foreach($course->quizzes as $quiz)
            <li>{{ $quiz->title }}</li>
        @endforeach
    </ul>
</div>
@endsection