@extends('admin.dashboards.layouts.master')

@section('title', 'Add Section for ' . $course->title)

@section('admin_content')
<div class="container">
    <h4>Add Section to: {{ $course->title }}</h4>

    {{-- Validation Errors --}}
    @include('components.validation-errors')

    <form action="{{ route('instructor.courses.sections.store') }}" method="POST">
        @csrf
        {{-- Hidden course_id --}}
        <input type="hidden" name="course_id" value="{{ $course->id }}">

        {{-- Section Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">Section Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        {{-- Section Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description (optional)</label>
            <textarea name="description" id="description" class="form-control" rows="4"></textarea>
        </div>

        {{-- Save Button --}}
        <button type="submit" class="btn btn-success">Create Section</button>
        <a href="{{ route('instructor.courses.content', $course->id) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
