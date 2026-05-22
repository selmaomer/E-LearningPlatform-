@extends('admin.dashboards.layouts.master')

@section('admin_content')
<div class="container">
    <h1 class="my-4">Edit Course</h1>

    @include('admin.partials.alerts')

    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $course->title) }}" required>
        </div>

        {{-- Short Description --}}
        <div class="mb-3">
            <label for="short_description" class="form-label">Short Description <span class="text-danger">*</span></label>
            <input type="text" name="short_description" class="form-control" value="{{ old('short_description', $course->short_description) }}" required>
        </div>

        {{-- Full Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Full Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description', $course->description) }}</textarea>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Instructor --}}
        <div class="mb-3">
            <label for="instructor_id" class="form-label">Instructor <span class="text-danger">*</span></label>
            <select name="instructor_id" class="form-select" required>
                <option value="">-- Select Instructor --</option>
                @foreach($instructors as $instructor)
                    <option value="{{ $instructor->id }}" {{ old('instructor_id', $course->instructor_id) == $instructor->id ? 'selected' : '' }}>
                        {{ $instructor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Level --}}
        <div class="mb-3">
            <label class="form-label">Difficulty Level <span class="text-danger">*</span></label>
            <select name="level" class="form-select" required>
                <option value="beginner" {{ old('level', $course->level)=='beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ old('level', $course->level)=='intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ old('level', $course->level)=='advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
        </div>

        {{-- Language --}}
        <div class="mb-3">
            <label for="language" class="form-label">Language</label>
            <input type="text" name="language" class="form-control" value="{{ old('language', $course->language) }}">
        </div>

        {{-- Thumbnail --}}
        <div class="mb-3">
            <label for="thumbnail" class="form-label">Course Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control">
            @if($course->thumbnail)
                <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="Thumbnail" class="mt-2" width="150">
            @endif
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select name="status" class="form-select" required>
                <option value="draft" {{ old('status', $course->status)=='draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $course->status)=='published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>

        {{-- Price --}}
        <div class="mb-3">
            <label for="price" class="form-label">Price ($)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $course->price) }}" min="0" step="0.01">
        </div>

        {{-- Duration --}}
        <div class="mb-3">
            <label class="form-label">Duration</label>
            <div class="row">
                <div class="col">
                    <input type="number" name="duration_hours" class="form-control" value="{{ old('duration_hours', $course->duration_hours) }}" min="0" placeholder="Hours">
                </div>
                <div class="col">
                    <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $course->duration_minutes) }}" min="0" max="59" placeholder="Minutes">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Update Course</button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
