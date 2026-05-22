@extends('admin.dashboards.layouts.master') 
@section('title', 'Student Dashboard')

@section('admin_content')
<div class="container py-5">
    <h1 class="mb-4 text-center text-md-start">Student Dashboard</h1>

    {{-- Stats --}}
    <div class="row g-4 mb-5">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card p-3 text-center shadow-sm h-100">
                <h6>Enrolled Courses</h6>
                <h2>{{ $enrolledCoursesCount }}</h2>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card p-3 text-center shadow-sm h-100">
                <h6>Completed Courses</h6>
                <h2>{{ $completedCoursesCount }}</h2>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card p-3 text-center shadow-sm h-100">
                <h6>In Progress</h6>
                <h2>{{ $inProgressCoursesCount }}</h2>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card p-3 text-center shadow-sm h-100">
                <h6>Certificates Earned</h6>
                <h2>{{ $certificatesEarned }}</h2>
            </div>
        </div>
    </div>

    {{-- Enrolled Courses List --}}
    <div class="mt-4">
        <h3 class="mb-3">Enrolled Courses</h3>

        @if($enrolledCourses->isEmpty())
            <div class="alert alert-info text-center">You are not enrolled in any course yet.</div>
        @else
            <div class="row g-3">
                @foreach($enrolledCourses as $enroll)
                    @php
                        $progress = $enroll->progress ?? 0;
                        $progress = min(max($progress, 0), 100);

                        if ($progress === 0) {
                            $barColor = 'bg-secondary';
                        } elseif ($progress <= 25) {
                            $barColor = 'bg-danger';
                        } elseif ($progress <= 75) {
                            $barColor = 'bg-warning';
                        } else {
                            $barColor = 'bg-success';
                        }
                    @endphp

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title mb-0">{{ $enroll->course?->title ?? 'Course Title' }}</h5>
                                    <small>{{ $progress }}% completed</small>
                                </div>
                                <p class="card-text flex-grow-1">
                                    {{ Str::limit($enroll->course?->description ?? 'No description available.', 120) }}
                                </p>
                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar {{ $barColor }}" role="progressbar" 
                                         style="width: {{ $progress }}%;" 
                                         aria-valuenow="{{ $progress }}" 
                                         aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <small class="text-muted">Enrolled at: {{ $enroll->created_at->format('d M Y') }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $enrolledCourses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection