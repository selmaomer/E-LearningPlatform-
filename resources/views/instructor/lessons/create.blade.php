@extends('admin.dashboards.layouts.master')

@section('title', 'Add Lesson for ' . $course->title)

@section('admin_content')

<div class="container">
     <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">
    &larr; Back
</a>
    <h4>Add Lesson to {{ $course->title }}</h4>

    @include('components.validation-errors')

    <form action="{{ route('instructor.lessons.store',$course) }}" method="POST">
        @csrf
        <input type="hidden" name="course_id" value="{{ $course->id }}">

        {{-- Section --}}
        <div class="mb-3">
            <label for="section_id" class="form-label">Section</label>
            <select name="section_id" id="section_id" class="form-control" required>
                <option value="">-- Select Section --</option>
                @forelse($sections as $section)
                    <option value="{{ $section->id }}"
                        {{ old('section_id', $sections->count() === 1 ? $sections->first()->id : '') == $section->id ? 'selected' : '' }}>
                        {{ $section->title }}
                    </option>
                @empty
                    <option value="">No sections found. Please add a section first.</option>
                @endforelse
            </select>
        </div>

        {{-- Lesson Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">Lesson Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        {{-- Video URL --}}
        <div class="mb-3">
            <label for="video_url" class="form-label">Video URL</label>
            <input type="url" name="video_url" id="video_url" class="form-control" 
                   value="{{ old('video_url') }}" placeholder="https://example.com/video.mp4">
        </div>

        {{-- Lesson Type --}}
        <div class="mb-3">
            <label for="type" class="form-label">Lesson Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Video</option>
                <option value="quiz" {{ old('type') == 'quiz' ? 'selected' : '' }}>Quiz</option>
            </select>
        </div>

        {{-- Free Lesson --}}
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_free" id="is_free" value="1" class="form-check-input" {{ old('is_free') ? 'checked' : '' }}>
            <label for="is_free" class="form-check-label">Free Lesson</label>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-success" {{ $sections->isEmpty() ? 'disabled' : '' }}>Add Lesson</button>
       
        @if($sections->isEmpty())
            <small class="text-danger d-block mt-1">You need to create a section before adding a lesson.</small>
        @endif
    </form>
</div>
@endsection
