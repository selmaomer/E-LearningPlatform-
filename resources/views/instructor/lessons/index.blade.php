@extends('admin.dashboards.layouts.master')

@section('title', 'Lessons for ' . $course->title)

@section('admin_content')
<div class="container">
    <h4>Lessons for: {{ $course->title }}</h4>

    {{-- Correct route name + course parameter --}}
    <a href="{{ route('instructor.lessons.create', ['course' => $course->id]) }}"
       class="btn btn-primary mb-3">
        + Add New Lesson
    </a>

    @foreach($sections as $section)
        <div class="card mb-3">
            <div class="card-header">
                <strong>Section: {{ $section->title }}</strong>
            </div>

            <div class="card-body">
                @if($section->lessons->count())
                    <ul class="list-group">
                        @foreach($section->lessons as $lesson)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $lesson->title }}

                                <span>
                                    {{-- Edit --}}
                                    <a href="{{ route('instructor.lessons.edit', $lesson->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('instructor.lessons.destroy', $lesson->id) }}"
                                          method="POST"
                                          class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this lesson?')">
                                            Delete
                                        </button>
                                    </form>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>No lessons yet in this section.</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
