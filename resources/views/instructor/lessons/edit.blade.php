@extends('admin.dashboards.layouts.master')

@section('title', 'Edit Lesson: ' . $lesson->title)

@section('admin_content')
<div class="container">
      <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">
    &larr; Back
</a>
    <h4>Edit Lesson: {{ $lesson->title }}</h4>

    @include('components.validation-errors')

    <form action="{{ route('instructor.lessons.update', $lesson->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Section --}}
        <div class="mb-3">
            <label for="section_id" class="form-label">Section</label>
            <select name="section_id" id="section_id" class="form-control" required>
                <option value="">-- Select Section --</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" 
                        {{ $lesson->section_id == $section->id ? 'selected' : '' }}>
                        {{ $section->title }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Lesson Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">Lesson Title</label>
            <input type="text" name="title" id="title" value="{{ $lesson->title }}" class="form-control" required>
        </div>

        {{-- Video URL --}}
        <div class="mb-3">
            <label for="video_url" class="form-label">Video URL</label>
            <input type="url" name="video_url" id="video_url" class="form-control" 
                   value="{{ old('video_url', $lesson->video_url) }}" placeholder="https://example.com/video.mp4">
        </div>

        {{-- Lesson Type --}}
        <div class="mb-3">
            <label for="type" class="form-label">Lesson Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="video" {{ $lesson->type == 'video' ? 'selected' : '' }}>Video</option>
                <option value="quiz" {{ $lesson->type == 'quiz' ? 'selected' : '' }}>Quiz</option>
            </select>
        </div>

        {{-- Free Lesson --}}
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_free" id="is_free" value="1" class="form-check-input"
                {{ $lesson->is_free ? 'checked' : '' }}>
            <label for="is_free" class="form-check-label">Free Lesson</label>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary">Update Lesson</button>
    </form>
</div>
@endsection
