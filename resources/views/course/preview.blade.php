@extends('admin.dashboards.layouts.master')

@section('title', $course->title . ' - Preview')

@section('admin_content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">

            {{-- Course Header --}}
            <h1>{{ $course->title }}</h1>
            <p class="text-muted">{{ $course->short_description }}</p>

            {{-- Instructor --}}
            <p>
                <strong>Instructor:</strong>
                {{ $course->instructor->name ?? 'N/A' }}
            </p>

            {{-- Category --}}
            <p>
                <strong>Category:</strong>
                {{ $course->category->name ?? 'N/A' }}
            </p>

            {{-- Level --}}
            <p>
                <strong>Level:</strong>
                {{ ucfirst($course->level) }}
            </p>

            {{-- Description --}}
            <hr>
            <h4>Description</h4>
            <div>
                {!! $course->description !!}
            </div>

            {{-- Sections Preview --}}
            <hr>
            <h4>Course Content (Preview)</h4>

            @foreach($course->sections as $section)
                <div class="card mb-2">
                    <div class="card-body">
                        <h5>{{ $section->title }}</h5>
                        <p class="text-muted">Lessons: {{ $section->lessons->count() }}</p>

                        <ul>
                            @foreach($section->lessons->take(2) as $lesson)
                                <li>
                                    {{ $lesson->title }}
                                    @if($lesson->is_preview)
                                        <span class="badge bg-success">Preview</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach

            <hr>
            <p class="text-muted">
                * This is a preview page. Enroll to unlock full course.
            </p>
        </div>

        <div class="col-md-4">
            {{-- Sidebar --}}
            <div class="card">
                <div class="card-body">
                    <h5>Course Details</h5>

                    <p><strong>Language:</strong> {{ $course->language }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($course->status) }}</p>
                    <p><strong>Price:</strong> {{ $course->price }}</p>

                    {{-- Enroll Button --}}
                    @auth
                        @if(auth()->user()->role === 'student')
                            <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-primary w-100">
                                    Enroll Now
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">
                            Login to Enroll
                        </a>
                    @endauth

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
