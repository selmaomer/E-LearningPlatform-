@extends('admin.dashboards.layouts.master')
@section('title', $course->title . ' - Learning Page')
@section('admin_content')

<div class="container d-flex">
    <!-- Sidebar -->
    <div class="col-md-3">
        <h5>Course Lessons</h5>
        @foreach($course->sections as $section)
            <div class="mb-2">
                <strong>{{ $section->title }}</strong>
                <ul class="list-group">
                    @foreach($section->lessons as $l)
                        <li class="list-group-item lesson-link {{ $l->id === $lesson->id ? 'active' : '' }}"
                            data-lesson-id="{{ $l->id }}">
                            {{ $l->title }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <!-- Lesson content -->
    <div class="col-md-9" id="lesson-content">
        @include('student.learning.lesson_partial', ['lesson' => $lesson, 'completed' => $completed, 'course' => $course])
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lessonLinks = document.querySelectorAll('.lesson-link');

    lessonLinks.forEach(link => {
        link.addEventListener('click', function() {
            const lessonId = this.dataset.lessonId;

            // Highlight active
            lessonLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');

            // AJAX request to load lesson
            fetch(`{{ url('/student/courses/' . $course->id . '/learning') }}/${lessonId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => document.getElementById('lesson-content').innerHTML = html)
            .catch(err => console.error(err));
        });
    });
});
</script>
@endsection
