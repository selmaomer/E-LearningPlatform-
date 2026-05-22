{{-- Name --}}
<div class="mb-3">
    <label class="form-label">Name</label>
    <input
        type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $user->name ?? '') }}"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Email --}}
<div class="mb-3">
    <label class="form-label">Email</label>
    <input
        type="email"
        name="email"
        class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? '') }}"
        required
    >
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Password (ONLY ON CREATE) --}}
@if(!isset($user))
<div class="mb-3">
    <label class="form-label">Password</label>
    <input
        type="password"
        name="password"
        class="form-control @error('password') is-invalid @enderror"
        required
    >
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input
        type="password"
        name="password_confirmation"
        class="form-control"
        required
    >
</div>
@endif

{{-- Role --}}
<div class="mb-3">
    <label class="form-label">Role</label>
    <select
        name="role"
        class="form-select @error('role') is-invalid @enderror"
        required
    >
        <option value="">Select role</option>
        <option value="admin"
            {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>
            Admin
        </option>
        <option value="instructor"
            {{ old('role', $user->role ?? '') === 'instructor' ? 'selected' : '' }}>
            Instructor
        </option>
        <option value="student"
            {{ old('role', $user->role ?? '') === 'student' ? 'selected' : '' }}>
            Student
        </option>
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Status --}}
<div class="mb-3">
    <label class="form-label">Status</label>
    <select
        name="status"
        class="form-select @error('status') is-invalid @enderror"
        required
    >
        <option value="1"
            {{ old('status', $user->status ?? 1) == 1 ? 'selected' : '' }}>
            Active
        </option>
        <option value="0"
            {{ old('status', $user->status ?? 1) == 0 ? 'selected' : '' }}>
            Inactive
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Profile Picture (ONLY ON EDIT) --}}
@if(isset($user))
<div class="mb-3">
    <label class="form-label">Profile Picture</label>
    <input
        type="file"
        name="avatar"
        class="form-control @error('avatar') is-invalid @enderror"
    >
    @error('avatar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($user->avatar)
        <img
            src="{{ asset('storage/'.$user->avatar) }}"
            class="mt-2 rounded"
            width="80"
        >
    @endif
</div>
@endif
