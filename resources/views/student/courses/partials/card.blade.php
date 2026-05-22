<div class="card h-100 shadow-sm">
    <img src="{{ $course->thumbnail }}" class="card-img-top">

    <div class="card-body d-flex flex-column">
        <h6>{{ $course->title }}</h6>
        <small class="text-muted">{{ $course->instructor->name }}</small>

        <p class="mt-2 text-muted">
            {{ Str::limit($course->short_description, 90) }}
        </p>

        <div class="mb-2">
            <span class="badge bg-info">{{ $course->category->name }}</span>
            <span class="badge bg-secondary">{{ ucfirst($course->difficulty) }}</span>
        </div>

        <div class="mt-auto">
            <strong>
                {{ $course->price > 0 ? '$'.$course->price : 'Free' }}
            </strong>

            <a href="{{ route('instructor.courses.show', $course) }}"
               class="btn btn-outline-primary btn-sm w-100 mt-2">
                View Details
            </a>
        </div>
    </div>
</div>
