@extends('admin.dashboards.layouts.master')
@section('title', 'Create Course')
@section('admin_content')
<div class="container">
    <h1>Create Course</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('instructor.courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label>Title *</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Short Description --}}
        <div class="mb-3">
            <label>Short Description *</label>
            <input type="text" name="short_description" class="form-control @error('short_description') is-invalid @enderror" value="{{ old('short_description') }}">
            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label>Description *</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label>Category *</label>
            <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Level --}}
        <div class="mb-3">
            <label>Level *</label>
            <select name="level" class="form-control @error('level') is-invalid @enderror">
                <option value="beginner" {{ old('level')=='beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ old('level')=='intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ old('level')=='advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
            @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Language --}}
        <div class="mb-3">
            <label>Language *</label>
            <input type="text" name="language" class="form-control @error('language') is-invalid @enderror" value="{{ old('language','English') }}">
            @error('language') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Thumbnail --}}
        <div class="mb-3">
            <label>Thumbnail</label>
            <input type="file" name="thumbnail" id="thumbnailInput" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/png, image/jpeg">
            @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-3">
                <img id="thumbnailPreview" src="{{ asset('admin/assets/img/default-course.png') }}" alt="Thumbnail Preview" width="150" class="rounded">
            </div>
        </div>

        {{-- Duration --}}
        <div class="mb-3">
            <label>Duration *</label>
            <div class="d-flex gap-2">
                <input type="number" name="duration_hours" class="form-control @error('duration_hours') is-invalid @enderror" placeholder="Hours" min="0" value="{{ old('duration_hours',0) }}">
                <input type="number" name="duration_minutes" class="form-control @error('duration_minutes') is-invalid @enderror" placeholder="Minutes" min="0" max="59" value="{{ old('duration_minutes',0) }}">
            </div>
        </div>

        {{-- Price --}}
        <div class="mb-3">
            <label>Price ($)</label>
            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" min="0" step="0.01" value="{{ old('price',0) }}">
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label>Status *</label>
            <select name="status" class="form-control @error('status') is-invalid @enderror">
                <option value="draft" {{ old('status','draft')=='draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status')=='published' ? 'selected' : '' }}>Published</option>
            </select>
            <small class="text-muted">You can publish later after adding lessons.</small>
        </div>

        {{-- Buttons --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Create Course</button>
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
const thumbnailInput = document.getElementById('thumbnailInput');
const thumbnailPreview = document.getElementById('thumbnailPreview');
thumbnailInput.addEventListener('change', function(e){
    const [file] = thumbnailInput.files;
    if(file) thumbnailPreview.src = URL.createObjectURL(file);
});
</script>
@endsection
