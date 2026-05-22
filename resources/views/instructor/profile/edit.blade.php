@extends('admin.dashboards.layouts.master') 
@section('title', 'Edit Profile')

@section('admin_content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Edit Profile</h4>
        </div>

        <div class="card-body">

            {{-- Success message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('instructor.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email (read-only) --}}
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                </div>

                {{-- Bio --}}
                <div class="mb-3">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" 
                              class="form-control @error('bio') is-invalid @enderror"
                              rows="4">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Phone --}}
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" 
                           name="phone" 
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Profile Picture --}}
                <div class="mb-4">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" 
                           name="profile_picture" 
                           accept="image/png, image/jpeg"
                           class="form-control @error('profile_picture') is-invalid @enderror">
                    <small class="text-muted">JPG or PNG • Max size 2MB</small>
                    @error('profile_picture')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    {{-- Current image --}}
                    <div class="mt-3">
                        <img src="{{ $user->profile_picture
                            ? asset('storage/' . $user->profile_picture)
                            : asset('admin/assets/img/avatar.png') }}" 
                             alt="Profile" width="120" height="120" class="rounded-circle">
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-save me-1"></i> Update Profile
                    </button>
                    <a href="{{ route('instructor.profile.show') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
