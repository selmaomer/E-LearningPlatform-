@extends('admin.dashboards.layouts.master')

@section('title', 'Change Password')

@section('admin_content')
<div class="container mt-5">
    <h2>Change Password</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('student.profile.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="current_password" class="form-label">Current Password *</label>
            <input
                type="password"
                name="current_password"
                id="current_password"
                class="form-control @error('current_password') is-invalid @enderror"
                required
            >
            @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="new_password" class="form-label">New Password *</label>
            <input
                type="password"
                name="new_password"
                id="new_password"
                class="form-control @error('new_password') is-invalid @enderror"
                required
            >
            @error('new_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="new_password_confirmation" class="form-label">Confirm New Password *</label>
            <input
                type="password"
                name="new_password_confirmation"
                id="new_password_confirmation"
                class="form-control"
                required
            >
        </div>

        <button class="btn btn-warning">Update Password</button>
    </form>
</div>
@endsection
