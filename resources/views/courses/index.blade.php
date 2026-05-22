@extends('admin.dashboards.layouts.master')

@section('title', 'Courses')

@section('content')
<div class="container">
    <h2 class="mb-4">Courses</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary mb-3">Add New Course</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Instructor</th>
                <th>Category</th>
                <th>Status</th>
                <th>Level</th>
                <th>Lessons</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>{{ $course->instructor->name ?? 'N/A' }}</td>
                <td>{{ $course->category->name ?? 'N/A' }}</td>
                <td>{{ ucfirst($course->status) }}</td>
                <td>{{ ucfirst($course->level) }}</td>
                <td>{{ $course->lessons()->count() }}</td>
                <td>
                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ route('admin.courses.content', $course->id) }}" class="btn btn-sm btn-info">Manage Content</a>

                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No courses found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $courses->links() }}
</div>
@endsection
