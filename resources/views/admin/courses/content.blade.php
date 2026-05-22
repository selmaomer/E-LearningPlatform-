@extends('admin.dashboards.layouts.master')
@section('title', 'Course Content')
@section('admin_content')

<div class="container mt-4">
    <h2>Manage Course Content: {{ $course->title }}</h2>

       

    {{-- Validation Errors --}}
    @include('components.validation-errors')

    {{-- ---------------- Add New Section ---------------- --}}
    <div class="card mb-4">
        <div class="card-header">Add New Section</div>
        <div class="card-body">
            <form action="{{ route('admin.courses.sections.store', $course) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="section_title">Section Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-primary mt-2">Add Section</button>
            </form>
        </div>
    </div>

    {{-- ---------------- Sections List ---------------- --}}
    @foreach($course->sections->sortBy('order') as $section)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $section->title }}</strong>

                <div>
                    {{-- Delete Section --}}
                    <form action="{{ route('admin.courses.sections.destroy', [$course, $section]) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete Section</button>
                    </form>
                </div>
            </div>

            <div class="card-body">

                {{-- ---------- Add New Lesson ---------- --}}
                <form action="{{ route('admin.courses.sections.lessons.store', [$course, $section]) }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <input type="text" name="title" class="form-control" placeholder="Lesson Title" required>
                        </div>
                        <div class="col-md-3">
                            <select name="type" class="form-select" required>
                                <option value="video">Video</option>
                                <option value="article">Article</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="content" class="form-control" placeholder="Video URL or Article Content" required>
                        </div>
                        <div class="col-md-1">
                            <button class="btn btn-success">Add</button>
                        </div>
                    </div>
                </form>

                {{-- ---------- Lessons List ---------- --}}
                @if($section->lessons->count() > 0)
                    <ul class="list-group mt-3">
                        @foreach($section->lessons->sortBy('order') as $lesson)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    {{ $lesson->title }}
                                    <small class="text-muted">({{ ucfirst($lesson->type) }})</small>
                                </span>

                                <div>
                                    {{-- Delete Lesson --}}
                                    <form action="{{ route('admin.courses.sections.lessons.destroy', [$course, $section, $lesson]) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete Lesson</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mt-2">No lessons added yet.</p>
                @endif

            </div>
        </div>
    @endforeach

</div>
@endsection
