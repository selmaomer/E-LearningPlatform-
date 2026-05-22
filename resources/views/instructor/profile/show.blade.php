@extends('admin.dashboards.layouts.master')

@section('title', 'Instructor Profile')

@section('admin_content')
<div class="container mt-5">
    <h2>My Profile</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <img src="{{ $user->profile_picture ? asset('storage/'.$user->profile_picture) : asset('admin/assets/img/default-avatar.png') }}"
                 alt="Profile Picture"
                 class="img-fluid rounded mb-3">

            <a href="{{ route('instructor.profile.edit', $user->id) }}" class="btn btn-primary w-100 mb-2">Edit Profile</a>
            <a href="{{ route('instructor.profile.password', $user->id) }}" class="btn btn-warning w-100">Change Password</a>
        </div>

        <div class="col-md-8">
            <table class="table table-borderless">
                <tr>
                    <th>Name:</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td>{{ $user->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Bio:</th>
                    <td>{{ $user->bio ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Member Since:</th>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
                <tr>
                    <th>Total Courses:</th>
                    <td>{{ $totalCourses }}</td>
                </tr>
                <tr>
                    <th>Total Students:</th>
                    <td>{{ $totalStudents }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
