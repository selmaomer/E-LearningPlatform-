@extends('admin.dashboards.layouts.master')
@section('title','Courses')
@section('admin_content')
<div class="container">
    <h1>My Courses</h1>

    @include('components.validation-errors')

    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary mb-3">
        + Create New Course
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Students</th>
                <th width="35%">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->title }}</td>
                    <td>
                        <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'secondary' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </td>
                    <td>{{ $course->enrollments_count ?? 0 }}</td>
                    <td>
                        <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <a href="{{ route('instructor.courses.content', $course) }}" class="btn btn-sm btn-info">
                            Manage Content
                        </a>

                        <form action="{{ route('instructor.courses.destroy', $course) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this course?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No courses yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
