@extends('admin.dashboards.layouts.master')

@section('title', 'Instructor Dashboard')

@section('admin_content')

<div class="container">

    <h2 class="mb-4">Instructor Dashboard</h2>

    {{-- Stats --}}
    <div class="row mb-4">

        {{-- Total Courses --}}
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Courses</h5>
                    <h3>{{ $totalCourses }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Students --}}
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Students</h5>
                    <h3>{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>

        {{-- Average Rating --}}
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Average Rating</h5>
                    <h3>
                        {{ $averageRating 
                            ? number_format($averageRating, 1) . ' ⭐' 
                            : 'No Rating' }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Courses List --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">My Courses</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Course Title</th>
                        <th>Enrollments</th>
                        <th>Rating</th>
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $courses->firstItem() + $loop->index }}</td>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->enrollments_count }}</td>
                            <td>
                                {{ $course->reviews_avg_rating 
                                    ? number_format($course->reviews_avg_rating, 1) . ' ⭐'
                                    : 'No Rating' }}
                            </td>
                            <td>{{ $course->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $courses->links() }}
            </div>
        </div>
    </div>

</div> 

@endsection
