@extends('admin.dashboards.layouts.master') 
@section('title', 'Browse Courses')
@section('admin_content')

<div class="container my-5">

    {{-- Search & Sort --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <form action="{{ route('student.courses.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Search by course title or instructor">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <form action="{{ route('student.courses.index') }}" method="GET">
                <select name="sort" class="form-select w-auto d-inline" onchange="this.form.submit()">
                    <option value="">Sort By</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest</option>
                </select>
            </form>
        </div>
    </div>

    <div class="row">

        {{-- Sidebar Filters --}}
        <div class="col-lg-3 mb-4">
            <form action="{{ route('student.courses.index') }}" method="GET">

                {{-- Categories --}}
                <h5>Categories</h5>
                @foreach($categories as $category)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="category[]" value="{{ $category->id }}"
                            {{ in_array($category->id, request('category', [])) ? 'checked' : '' }}>
                        <label class="form-check-label">{{ $category->name }}</label>
                    </div>
                @endforeach

                {{-- Difficulty --}}
                <h5 class="mt-4">Difficulty</h5>
                @foreach(['beginner','intermediate','advanced'] as $level)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="difficulty[]" value="{{ $level }}"
                            {{ in_array($level, request('difficulty', [])) ? 'checked' : '' }}>
                        <label class="form-check-label text-capitalize">{{ $level }}</label>
                    </div>
                @endforeach

                {{-- Price --}}
                <h5 class="mt-4">Price</h5>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="free" value="1" {{ request('free') ? 'checked' : '' }}>
                    <label class="form-check-label">Free Only</label>
                </div>
                <label for="min_price">Price Range</label>
                <input type="number" name="min_price" class="form-control mb-2" placeholder="Min" value="{{ request('min_price') }}">
                <input type="number" name="max_price" class="form-control mb-3" placeholder="Max" value="{{ request('max_price') }}">

                <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                <a href="{{ route('student.courses.index') }}" class="btn btn-secondary w-100 mt-2">Clear All</a>
            </form>
        </div>

        {{-- Courses Grid --}}
        <div class="col-lg-9">
            @if($courses->isEmpty())
                <div class="text-center py-5">
                    <p class="fs-5">No courses found matching your criteria.</p>
                </div>
            @else
                <div class="row">
                    @foreach($courses as $course)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body d-flex flex-column">

                                    {{-- Thumbnail at the top of the card body --}}
                                    <img src="{{ $course->thumbnail 
        ? asset('storage/' . $course->thumbnail) 
        : asset('admin/assets/img/default-course.png') }}"
     class="card-img-top"
     style="height:180px; object-fit:cover;"
     alt="{{ $course->title }}">


                                    {{-- Course Title --}}
                                    <h5 class="card-title">{{ $course->title }}</h5>
                                    <p class="text-muted mb-1">Instructor: {{ $course->instructor->name }}</p>

                                    {{-- Short description --}}
                                    <p class="mb-2" style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                        {{ $course->short_description }}
                                    </p>

                                    {{-- Badges --}}
                                    <div class="mb-2">
                                        <span class="badge bg-primary">{{ $course->category->name }}</span>
                                        <span class="badge bg-secondary text-capitalize">{{ $course->difficulty }}</span>
                                    </div>

                                    {{-- Rating --}}
                                    @if($course->reviews_avg_rating)
                                        <p class="mb-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= round($course->reviews_avg_rating) ? '-fill text-warning' : '' }}"></i>
                                            @endfor
                                            <small>({{ number_format($course->reviews_avg_rating, 1) }})</small>
                                        </p>
                                    @endif

                                    {{-- Students & Duration --}}
                                    <p class="mb-2 small text-muted">
                                        {{ $course->enrollments_count }} students • {{ $course->total_duration ?? 0 }} hours
                                    </p>

                                    {{-- Price --}}
                                    <h6 class="mt-auto">
                                        @if($course->price == 0)
                                            Free
                                        @else
                                            ${{ number_format($course->price, 2) }}
                                        @endif
                                    </h6>

                                    <a href="{{ route('student.courses.show', $course) }}" class="btn btn-sm btn-primary mt-2">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $courses->withQueryString()->links() }}
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
