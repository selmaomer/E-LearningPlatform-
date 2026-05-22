@extends('admin.dashboard.layouts.admin')

@section('title', 'Course Details')

@section('admin_content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col">
            <h4 class="mb-1">Course Details</h4>
            <p class="text-muted mb-0">
                Add learning objectives and additional information for
                <strong>{{ $course->title }}</strong>
            </p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.storeDetails', $course) }}">
        @csrf

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">What you'll learn</h5>
                <small class="text-muted">Add at least 3 learning objectives</small>
            </div>

            <div class="card-body">
                <div id="objectives-wrapper">

                    {{-- Existing / Default Objectives --}}
                    @php
                        $objectives = old('objectives', $course->objectives->pluck('objective')->toArray());
                        if(count($objectives) < 3) {
                            $objectives = array_pad($objectives, 3, '');
                        }
                    @endphp

                    @foreach($objectives as $objective)
                        <div class="input-group mb-3 objective-item">
                            <input
                                type="text"
                                name="objectives[]"
                                class="form-control"
                                placeholder="e.g. Build real-world applications"
                                value="{{ $objective }}"
                                required
                            >
                            <button type="button" class="btn btn-outline-danger remove-objective">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm btn-outline-primary" id="add-objective">
                    <i class="fas fa-plus me-1"></i> Add Objective
                </button>
            </div>
        </div>

        {{-- Additional Information --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Additional Information</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Requirements / Prerequisites</label>
                    <textarea
                        name="requirements"
                        class="form-control"
                        rows="3"
                        placeholder="e.g. Basic programming knowledge"
                    >{{ old('requirements', $course->requirements ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Who this course is for</label>
                    <textarea
                        name="audience"
                        class="form-control"
                        rows="3"
                        placeholder="e.g. Beginners who want to learn web development"
                    >{{ old('audience', $course->audience ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Duration (Hours)</label>
                        <input
                            type="number"
                            min="0"
                            name="duration_hours"
                            class="form-control"
                            value="{{ old('duration_hours', $course->duration_hours ?? 0) }}"
                            required
                        >
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Duration (Minutes)</label>
                        <input
                            type="number"
                            min="0"
                            max="59"
                            name="duration_minutes"
                            class="form-control"
                            value="{{ old('duration_minutes', $course->duration_minutes ?? 0) }}"
                            required
                        >
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Price</label>
                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            name="price"
                            class="form-control"
                            value="{{ old('price', $course->price ?? 0) }}"
                            required
                        >
                        <small class="text-muted">Set 0 for free courses</small>
                    </div>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('courses.create') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            <button type="submit" class="btn btn-primary">
                Save & Continue
                <i class="fas fa-arrow-right ms-1"></i>
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('add-objective').addEventListener('click', function () {
    const wrapper = document.getElementById('objectives-wrapper');

    const div = document.createElement('div');
    div.classList.add('input-group', 'mb-3', 'objective-item');

    div.innerHTML = `
        <input type="text" name="objectives[]" class="form-control" required
               placeholder="e.g. Understand core concepts">
        <button type="button" class="btn btn-outline-danger remove-objective">
            <i class="fas fa-times"></i>
        </button>
    `;

    wrapper.appendChild(div);
});

document.addEventListener('click', function (e) {
    if (e.target.closest('.remove-objective')) {
        const items = document.querySelectorAll('.objective-item');
        if (items.length > 3) {
            e.target.closest('.objective-item').remove();
        }
    }
});
</script>
@endpush
