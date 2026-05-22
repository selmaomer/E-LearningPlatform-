@extends('admin.dashboards.layouts.master')

@section('admin_content')
<div class="container">
    <h1>My Profile</h1>

    <div class="card p-4">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>

        @if(isset($coursesCompleted))
            <p><strong>Completed Courses:</strong> {{ $coursesCompleted }}</p>
        @endif
    </div>
</div>
@endsection
