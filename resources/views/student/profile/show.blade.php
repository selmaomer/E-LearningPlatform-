@extends('admin.dashboards.layouts.master')
@section('title', 'Show Profile')
@section('admin_content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="text-center mb-4">
               <img 
    src="{{ asset('storage/' . $user->profile_picture) }}" 
    alt="Profile Picture"
    class="rounded-full w-32 h-32"  />

                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ ucfirst($user->role) }}</p>
            </div>

            <hr>

            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? '—' }}</p>
            <p><strong>Bio:</strong> {{ $user->bio ?? '—' }}</p>
            <p><strong>Member Since:</strong> {{ $user->created_at->format('d M Y') }}</p>

            <hr>

            {{-- Student Stats --}}
            <h5>Student Statistics</h5>
            <ul>
                <li><strong>Enrolled Courses:</strong> {{ $enrolledCourses }}</li>
                <li><strong>Completed Courses:</strong> {{ $completedCourses }}</li>
            </ul>

        </div>
    </div>
</div>
@endsection
