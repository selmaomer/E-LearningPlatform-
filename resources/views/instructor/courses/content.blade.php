@extends('admin.dashboards.layouts.master')

@section('title', 'Course Content: ' . $course->title)

@section('admin_content')
<div class="container">

    <h4>Course: {{ $course->title }}</h4>

    {{-- Add Section Button --}}
    <a href="{{ route('instructor.courses.sections.create', $course->id) }}" class="btn btn-primary mb-3">
        + Add Section
    </a>

    {{-- Display Sections --}}
    @foreach($course->sections()->orderBy('order')->get() as $section)
        <div class="card mb-3" id="section-{{ $section->id }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $section->order }}. {{ $section->title }}</strong>
                    <small class="text-muted">({{ $section->lessons()->count() }} lessons)</small>
                </div>

                <div>
                    {{-- Reorder --}}
                    <form action="{{ route('instructor.sections.reorder') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="section_id" value="{{ $section->id }}">
                        <button type="submit" name="direction" value="up" class="btn btn-sm btn-secondary">↑</button>
                        <button type="submit" name="direction" value="down" class="btn btn-sm btn-secondary">↓</button>
                    </form>

                    {{-- Edit Section --}}
                    <a href="{{ route('instructor.sections.edit', $section->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    {{-- Delete Section --}}
                    <form action="{{ route('instructor.sections.destroy', $section->id) }}" method="POST" class="d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this section?')"
                            {{ $section->lessons()->count() > 0 ? 'disabled title=Cannot delete section with lessons' : '' }}>
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            {{-- Section body --}}
            <div class="card-body">
                @if($section->description)
                    <p>{{ $section->description }}</p>
                @endif

                {{-- LESSON LIST (VISIBLE) --}}
                @if($section->lessons()->count() > 0)
                    <ul class="list-group">
                        @foreach($section->lessons()->orderBy('order')->get() as $lesson)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $lesson->title }}

                                <span>
                                    {{-- Edit Lesson --}}
                                    <a href="{{ route('instructor.lessons.edit', $lesson->id) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    {{-- Delete Lesson --}}
                                    <form action="{{ route('instructor.lessons.destroy', $lesson->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this lesson?')">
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

                {{-- Add Lesson Button (Correct section_id) --}}
                <a href="{{ route('instructor.lessons.create', ['course' => $course->id, 'section' => $section->id]) }}" class="btn btn-sm btn-primary mt-2">
                    + Add Lesson
                </a>
            </div>
        </div>
    @endforeach

</div>
@endsection
