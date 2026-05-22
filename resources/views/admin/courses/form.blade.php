{{-- Shared course form --}}

{{-- Course Title --}}
<div class="mb-3">
    <label for="title" class="form-label">Course Title</label>
    <input type="text" name="title" class="form-control" 
           value="{{ old('title', $course->title ?? '') }}" maxlength="200" required>
</div>

{{-- Short Description --}}
<div class="mb-3">
    <label for="short_description" class="form-label">Short Description</label>
    <input type="text" name="short_description" class="form-control"
           value="{{ old('short_description', $course->short_description ?? '') }}" maxlength="200" required>
</div>

{{-- Full Description --}}
<div class="mb-3">
    <label for="description" class="form-label">Full Description</label>
    <textarea name="description" class="form-control rich-text" rows="5" required>{{ old('description', $course->description ?? '') }}</textarea>
</div>

{{-- Category --}}
<div class="mb-3">
    <label for="category_id" class="form-label">Category</label>
    <select name="category_id" class="form-select" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $course->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- Difficulty Level --}}
<div class="mb-3">
    <label class="form-label">Difficulty Level</label><br>
    @foreach(['beginner','intermediate','advanced'] as $level)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="level" value="{{ $level }}"
                {{ old('level', $course->level ?? '') === $level ? 'checked' : '' }} required>
            <label class="form-check-label">{{ ucfirst($level) }}</label>
        </div>
    @endforeach
</div>

{{-- Language --}}
<div class="mb-3">
    <label for="language" class="form-label">Language</label>
    <input type="text" name="language" class="form-control"
           value="{{ old('language', $course->language ?? '') }}" required>
</div>

{{-- Instructor --}}
<div class="mb-3">
    <label for="instructor_id" class="form-label">Instructor</label>
    <select name="instructor_id" class="form-select" required>
        <option value="">Select Instructor</option>
        @foreach($instructors as $instructor)
            <option value="{{ $instructor->id }}"
                {{ old('instructor_id', $course->instructor_id ?? '') == $instructor->id ? 'selected' : '' }}>
                {{ $instructor->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- Thumbnail --}}
<div class="mb-3">
    <label for="thumbnail" class="form-label">Course Thumbnail</label>
    <input type="file" name="thumbnail" class="form-control" accept="image/*">
    @if(!empty($course->thumbnail))
        <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="Thumbnail" width="120" class="mt-2">
    @endif
    <small>Recommended size: 600x400px, max 2MB</small>
</div>

{{-- Status --}}
<div class="mb-3">
    <label class="form-label">Course Status</label><br>
    @foreach(['draft','published'] as $status)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" value="{{ $status }}"
                {{ old('status', $course->status ?? '') === $status ? 'checked' : '' }} required>
            <label class="form-check-label">{{ ucfirst($status) }}</label>
        </div>
    @endforeach
</div>
