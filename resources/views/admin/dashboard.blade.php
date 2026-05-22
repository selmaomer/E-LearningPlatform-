@extends('admin.dashboards.layouts.master')

@section('title', 'Admin Dashboard')

@section('admin_content')
<div class="container-fluid">
    {{-- Welcome --}}
    <div class="mb-4 text-center text-md-start">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p>Here’s a quick overview of your platform stats.</p>
    </div>

    {{-- Stats Cards --}}
  <div class="row g-3 mb-4 d-flex align-items-stretch">
    <div class="col-12 col-sm-6 col-md-3 d-flex">
        <div class="card p-3 text-center shadow-sm flex-fill d-flex flex-column justify-content-center">
            <h5>Total Users</h5>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3 d-flex">
        <div class="card p-3 text-center shadow-sm flex-fill d-flex flex-column justify-content-center">
            <h5>Total Courses</h5>
            <h2>{{ $totalCourses }}</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3 d-flex">
        <div class="card p-3 text-center shadow-sm flex-fill d-flex flex-column justify-content-center">
            <h5>Total Enrollments</h5>
            <h2>{{ $totalEnrollments }}</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3 d-flex">
        <div class="card p-3 text-center shadow-sm flex-fill d-flex flex-column justify-content-center">
            <h5>Total Revenue</h5>
            <h2>${{ number_format($totalRevenue, 2) }}</h2>
        </div>
    </div>
</div>
    {{-- Recent Registrations --}}
    <div class="mb-4">
        <h4>Recent Registrations</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Enrollments --}}
    <div class="mb-4">
        <h4>Recent Enrollments</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Course</th>
                        <th>Progress</th>
                        <th>Enrolled At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentEnrollments as $enroll)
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
                        <tr>
                            <td>{{ $enroll->user->name ?? 'N/A' }}</td>
                            <td>{{ $enroll->course->title ?? 'N/A' }}</td>
                            <td>
                                <div class="progress" style="height: 20px; min-width: 120px;">
                                    <div class="progress-bar {{ $barColor }}" role="progressbar"
                                         style="width: {{ $progress }}%;" 
                                         aria-valuenow="{{ $progress }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        {{ $progress }}%
                                    </div>
                                </div>
                            </td>
                            <td>{{ $enroll->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row g-3 mt-4">
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary w-100 p-3 shadow-sm mb-2 mb-md-0">Manage Users</a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-success w-100 p-3 shadow-sm mb-2 mb-md-0">Manage Courses</a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-warning w-100 p-3 shadow-sm">Manage Categories</a>
        </div>
    </div>
</div>
@endsection