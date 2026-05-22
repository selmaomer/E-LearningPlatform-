@extends('admin.dashboards.layouts.master')
@section('title', $course->title . ' - Learning Page')
@section('admin_content')
<div class="container-fluid">
    {{-- Top Bar --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4>{{ $course->title }}</h4>
            <p class="mb-0">
                Course Progress: {{ count($completedLessonIds) }} / {{ $allLessons->count() }} 
                ({{ $progressPercentage }}% complete)
            </p>
        </div>
        <div>
            <a href="{{ route('student.courses.index') }}" class="btn btn-outline-secondary">Back to My Courses</a>
        </div>
    </div>

    {{-- Progress Bar --}}
    <div class="progress mb-4" style="height: 20px;">
        <div class="progress-bar bg-success" role="progressbar"
             style="width: {{ $progressPercentage }}%;" aria-valuenow="{{ $progressPercentage }}"
             aria-valuemin="0" aria-valuemax="100">
             {{ $progressPercentage }}%
        </div>
    </div>

    <div class="row">
        {{-- Sidebar: Sections & Lessons --}}
        <div class="col-md-3">
            <h5>Course Curriculum</h5>
            <div class="accordion" id="sectionsAccordion">
                @foreach($sections as $section)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading{{ $section->id }}">
                            <button class="accordion-button collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse{{ $section->id }}" 
                                    aria-expanded="false" aria-controls="collapse{{ $section->id }}">
                                {{ $section->title }}
                            </button>
                        </h2>
                        <div id="collapse{{ $section->id }}" class="accordion-collapse collapse" 
                             aria-labelledby="heading{{ $section->id }}" data-bs-parent="#sectionsAccordion">
                            <div class="accordion-body p-0">
                                <ul class="list-group list-group-flush">
                                    @foreach($section->lessons as $lesson)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <a href="{{ route('student.learning.show', [$course->id, $lesson->id]) }}" class="flex-grow-1">
                                                @if($lesson->type === 'video') 🎥 @else 📝 @endif
                                                {{ $lesson->title }}
                                                <small>({{ $lesson->duration }} min)</small>
                                            </a>
                                            @if(in_array($lesson->id, $completedLessonIds))
                                                <span class="badge bg-success rounded-pill">✔</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-md-9">
            <div class="p-4 bg-light border rounded">
                <h3>Welcome to {{ $course->title }}</h3>
                <p>
                    You are enrolled in this course. Use the sidebar to navigate through lessons.
                    Completed lessons will show a checkmark. Your progress is shown at the top.
                </p>

                @if($allLessons->isNotEmpty())
                    <p><strong>First Lesson:</strong> 
                        <a href="{{ route('student.learning.show', [$course->id, $allLessons->first()->id]) }}">
                            {{ $allLessons->first()->title }}
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
