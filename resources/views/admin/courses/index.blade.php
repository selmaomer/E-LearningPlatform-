@extends('admin.dashboards.layouts.master')

@section('admin_content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="fw-bold mb-2">Courses</h2>
        <a href="{{ route('admin.courses.create') }}" 
           class="btn btn-primary shadow-sm">
            + Create Course
        </a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Category</th>
                            <th>Instructor</th>
                            <th>Students</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($courses as $course)

                            {{-- Status Badge --}}
                            @php
                                $statusColor = $course->status === 'published'
                                    ? 'success'
                                    : 'secondary';
                            @endphp

                            <tr>
                                <td class="fw-semibold">{{ $course->id }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $course->title }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusColor }}">
                                        {{ ucfirst($course->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $course->category->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $course->instructor->name ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $course->students_count ?? 0 }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-2 flex-wrap">

                                        <a href="{{ route('admin.courses.edit', $course->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <a href="{{ route('admin.courses.content', $course->id) }}"
                                           class="btn btn-sm btn-info">
                                            Content
                                        </a>

                                        <form action="{{ route('admin.courses.destroy', $course->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        No courses found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-end">
        {{ $courses->links() }}
    </div>

</div>
@endsection