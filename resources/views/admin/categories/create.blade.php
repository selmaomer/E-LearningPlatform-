@extends('admin.dashboards.layouts.master')
@section('title', 'Create categories')
@section('admin_content')
<div class="container py-4">
    <h3>Basic Information</h3>

    <!-- Back Button -->
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary mb-3">
        &larr; Back
    </a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <div class="form-group mb-2">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group mb-2">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <button class="btn btn-primary mt-2" type="submit">
            Save Category
        </button>
    </form>
</div>
@endsection
