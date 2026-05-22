@extends('admin.dashboards.layouts.master')

@section('title', 'Create Course')

@section('admin_content')
<div class="container">
    <h2>Create Course</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Short Description</label>
            <input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Full Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Level</label>
            <select name="level" class="form-select" required>
                <option value="">Select Level</option>
                <option value="beginner" {{ old('level')=='beginner'?'selected':'' }}>Beginner</option>
                <option value="intermediate" {{ old('level')=='intermediate'?'selected':'' }}>Intermediate</option>
                <option value="advanced" {{ old('level')=='advanced'?'selected':'' }}>Advanced</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Language</label>
            <input type="text" name="language" class="form-control" value="{{ old('language','English') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="draft" {{ old('status')=='draft'?'selected':'' }}>Draft</option>
                <option value="published" {{ old('status')=='published'?'selected':'' }}>Published</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id')==$category->id?'selected':'' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Create Course</button>
    </form>
</div>
@endsection
