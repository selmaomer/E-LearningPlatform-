@extends('admin.dashboards.layouts.master')

@section('title', 'Edit Section')

@section('admin_content')
<div class="container">

    <h4>Edit Section</h4>
    <p class="text-muted">
        Course: <strong>{{ $section->course->title }}</strong>
    </p>

    {{-- Validation Errors --}}
    @include('components.validation-errors')

    {{-- Update Section Form --}}
    <form action="{{ route('instructor.courses.sections.update', $section->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Section Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">
                Section Title <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="title"
                id="title"
                class="form-control"
                value="{{ old('title', $section->title) }}"
                required
            >
        </div>

        {{-- Section Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">
                Description (optional)
            </label>
            <textarea
                name="description"
                id="description"
                class="form-control"
                rows="4"
            >{{ old('description', $section->description) }}</textarea>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">
                Update Section
            </button>

            <a href="{{ route('instructor.courses.content', $section->course_id) }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>
@endsection
