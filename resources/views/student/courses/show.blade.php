@extends('admin.dashboards.layouts.master')
@section('title', $course->title ?? 'Course Details')
@section('admin_content')

<div class="container my-5">
    <div class="row">

        {{-- Main Content --}}
        <div class="col-lg-8">

            {{-- Header --}}
            <div class="mb-4">
                <h1 class="mb-2">{{ $course->title ?? 'Untitled Course' }}</h1>
                <p class="text-muted">{{ $course->short_description ?? '' }}</p>

                <div class="d-flex align-items-center mb-2">
                    <img src="{{ $course->instructor->photo ?? 'https://via.placeholder.com/50' }}" 
                         alt="{{ $course->instructor->name ?? 'Instructor' }}" 
                         class="rounded-circle me-2" width="50" height="50">
                    <span class="fw-bold">{{ $course->instructor->name ?? 'Instructor not available' }}</span>
                </div>

                <div class="d-flex align-items-center mb-1">
                    @if(!is_null($course->reviews_avg_rating))
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($course->reviews_avg_rating) ? '-fill text-warning' : '' }}"></i>
                        @endfor
                        <span class="ms-2">{{ number_format($course->reviews_avg_rating, 1) }} ({{ $course->reviews->count() ?? 0 }} reviews)</span>
                    @endif
                </div>

                <p class="text-muted mb-0">
                    {{ $course->enrollments_count ?? 0 }} students • 
                    Last updated: {{ $course->updated_at?->format('M d, Y') ?? 'N/A' }}
                </p>
                <p class="text-muted">
                    Language: {{ $course->language ?? 'English' }} • 
                    Total duration: {{ $course->total_duration ?? 0 }} hours
                </p>
            </div>

            {{-- What you'll learn --}}
            @if(!empty($course->objectives) && $course->objectives->isNotEmpty())
                <div class="mb-4">
                    <h4>What you'll learn</h4>
                    <ul class="list-unstyled">
                        @foreach($course->objectives as $objective)
                            <li><i class="bi bi-check-lg text-success me-2"></i>{{ $objective->objective ?? '' }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Course Content --}}
            @if(!empty($course->sections) && $course->sections->isNotEmpty())
                <div class="mb-4">
                    <h4>Course Content</h4>
                    @foreach($course->sections as $section)
                        <div class="mb-3">
                            <h5>{{ $section->title ?? 'Untitled Section' }}</h5>
                            @if(!empty($section->lessons) && $section->lessons->isNotEmpty())
                                <ul class="list-group">
                                    @foreach($section->lessons as $lesson)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                @if($lesson->can_preview ?? false)
                                                    <i class="bi bi-play-circle-fill text-primary me-2"></i>
                                                @else
                                                    <i class="bi bi-lock-fill text-secondary me-2"></i>
                                                @endif
                                                {{ $lesson->title ?? 'Untitled Lesson' }}
                                            </div>
                                            <span class="badge bg-light text-muted">{{ $lesson->duration ?? 0 }} min</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">No lessons available in this section.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Requirements --}}
            @if(!empty($course->requirements))
                <div class="mb-4">
                    <h4>Requirements</h4>
                    <p>{{ $course->requirements }}</p>
                </div>
            @endif

            {{-- Full Description --}}
            <div class="mb-4">
                <h4>Course Description</h4>
                {!! $course->full_description ?? '' !!}
            </div>

            {{-- Instructor --}}
            <div class="mb-4 p-3 border rounded">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ $course->instructor->photo ?? 'https://via.placeholder.com/80' }}" 
                         alt="{{ $course->instructor->name ?? 'Instructor' }}" 
                         class="rounded-circle me-3" width="80" height="80">
                    <div>
                        <h5 class="mb-0">{{ $course->instructor->name ?? 'Instructor not available' }}</h5>
                        <small class="text-muted">{{ $course->instructor->bio ?? 'Instructor Bio not provided.' }}</small>
                    </div>
                </div>
                <div class="mt-2">
                    <p class="mb-0">{{ $course->enrollments_count ?? 0 }} students • {{ $course->reviews->count() ?? 0 }} reviews</p>
                </div>
            </div>

            {{-- Student Reviews --}}
            @if(!empty($course->reviews) && $course->reviews->isNotEmpty())
                <div class="mb-4">
                    <h4>Student Reviews</h4>
                    @foreach($course->reviews as $review)
                        <div class="mb-3 p-3 border rounded">
                            <div class="d-flex align-items-center mb-1">
                                <strong>{{ $review->user->name ?? 'Anonymous' }}</strong>
                                <span class="ms-3">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= ($review->rating ?? 0) ? '-fill text-warning' : '' }}"></i>
                                    @endfor
                                </span>
                            </div>
                            <p class="mb-0">{{ $review->comment ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card mb-4 shadow-sm">
                @if(!empty($course->thumbnail))
                    <img src="{{ $course->thumbnail }}" class="card-img-top" alt="{{ $course->title ?? 'Course' }}">
                @endif
                <div class="card-body">
                    <h3 class="card-title">
                        @if(($course->price ?? 0) == 0)
                            Free
                        @else
                            ${{ number_format($course->price ?? 0, 2) }}
                        @endif
                    </h3>

                    {{-- Enroll / Go to Course --}}
                    @if($course->is_enrolled ?? false)
                        <a href="{{ route('student.learning.index', (['course' => $course->id]) ) }}" class="btn btn-success w-100 mb-2">
                            Go to Course
                        </a>
                    @else
      <form action="{{ route('student.courses.enroll', (['course' => $course->id])) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 mb-2">Enroll Now</button>
                        </form>
                    @endif

                    {{-- Wishlist --}}
                    <button class="btn btn-outline-secondary w-100 mb-3"><i class="bi bi-heart"></i> Add to Wishlist</button>

                    {{-- What's included --}}
                    <h5>What's included</h5>
                    <ul class="list-unstyled mb-0">
                        <li><i class="bi bi-play-circle-fill me-2 text-primary"></i>{{ $course->total_duration ?? 0 }} hours video</li>
                        <li><i class="bi bi-file-earmark-arrow-down-fill me-2 text-secondary"></i>{{ $course->resources_count ?? 0 }} downloadable resources</li>
                        <li><i class="bi bi-award-fill me-2 text-warning"></i>Certificate of completion</li>
                        <li><i class="bi bi-infinity text-info me-2"></i>Lifetime access</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
