<div class="row">

    {{-- Sidebar --}}
    <div class="col-md-3">
        <h5 class="mb-3">{{ $course->title }} - Sections</h5>
        <div class="list-group">
            @foreach($sections as $section)
                <div class="mb-2">
                    <strong>{{ $section->title }}</strong>
                    <ul class="list-group list-group-flush">
                        @foreach($section->lessons as $secLesson)
                            <li class="list-group-item d-flex justify-content-between align-items-center
                                {{ in_array($secLesson->id, $completedLessonIds) ? 'bg-light text-success' : '' }}
                                {{ $lesson->id === $secLesson->id ? 'active fw-bold' : '' }}">
                                
                                <a href="javascript:void(0)" 
                                   class="lesson-link" 
                                   data-course="{{ $course->id }}" 
                                   data-lesson="{{ $secLesson->id }}">
                                    {{ $secLesson->title }}
                                </a>

                                @if(in_array($secLesson->id, $completedLessonIds))
                                    <span class="badge bg-success rounded-pill">✔</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Lesson Content --}}
    <div class="col-md-9">
        <div id="lesson-content">
            <h3>{{ $lesson->title }}</h3>

            {{-- Video embed --}}
            @if(!empty($lesson->video_embed))
                <iframe width="100%" height="400" 
                        src="{{ $lesson->video_embed }}" 
                        title="YouTube video" frameborder="0" allowfullscreen>
                </iframe>
            @endif

            {{-- Lesson content --}}
            @if(!empty($lesson->content))
                <div>{!! $lesson->content !!}</div>
            @endif

            {{-- Mark as Complete button --}}
            @if(!in_array($lesson->id, $completedLessonIds))
                <button id="completeLessonBtn" data-lesson="{{ $lesson->id }}" class="btn btn-success mt-3">
                    Mark as Complete
                </button>
            @else
                <span class="badge bg-success rounded-pill mt-3">✔ Completed</span>
            @endif
        </div>
    </div>
</div>

{{-- AJAX script --}}
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // Load lesson dynamically when clicking sidebar
    $(document).on('click', '.lesson-link', function() {
        let courseId = $(this).data('course');
        let lessonId = $(this).data('lesson');

        $.ajax({
            url: '/student/learning/' + courseId + '/lesson/' + lessonId,
            type: 'GET',
            success: function(res) {
                $('#lesson-content').html(res);

                // Highlight active lesson in sidebar
                $('.list-group-item').removeClass('active fw-bold');
                $('a[data-lesson="'+lessonId+'"]').closest('li').addClass('active fw-bold');
            },
            error: function() {
                alert('Failed to load lesson.');
            }
        });
    });

    // Mark lesson complete dynamically
    $(document).on('click', '#completeLessonBtn', function() {
        let lessonId = $(this).data('lesson');
        let btn = $(this);

        $.ajax({
            url: '/student/learning/{{ $course->id }}/lesson/' + lessonId + '/complete',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                // Replace button with completed badge
                btn.replaceWith('<span class="badge bg-success rounded-pill mt-3">✔ Completed</span>');

                // Update sidebar dynamically
                let sidebarLink = $('a[data-lesson="'+lessonId+'"]');
                sidebarLink.siblings('.badge').remove();
                sidebarLink.after('<span class="badge bg-success rounded-pill">✔</span>');
                sidebarLink.closest('li').addClass('bg-light text-success');
            },
            error: function() {
                alert('Failed to mark lesson complete.');
            }
        });
    });

});
</script>
@endpush
