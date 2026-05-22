@php
    $videoUrl = $lesson->video_url;

    $videoId = null;

    if ($videoUrl) {
        if (preg_match("/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w\-]+)/", $videoUrl, $matches)) {
            $videoId = $matches[1];
        } elseif (preg_match("/youtube\.com\/embed\/([\w\-]+)/", $videoUrl, $matches)) {
            $videoId = $matches[1];
        }
    }

    $embedUrl = $videoId ? "https://www.youtube.com/embed/$videoId" : null;
@endphp

<h2>{{ $lesson->title }}</h2>

@if($embedUrl)
    <div class="lesson-video mb-3" style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
        <iframe 
            src="{{ $embedUrl }}" 
            title="Lesson Video" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen
            style="position:absolute; top:0; left:0; width:100%; height:100%;"></iframe>
    </div>
@else
    <div class="alert alert-warning">
        Video cannot be played. <a href="{{ $lesson->video_url }}" target="_blank">Watch on YouTube</a>
    </div>
@endif

<button id="completeLessonBtn" class="btn {{ $completed ? 'btn-secondary' : 'btn-success' }}" {{ $completed ? 'disabled' : '' }}>
    {{ $completed ? 'Completed' : 'Mark as Complete' }}
</button>

<div id="completeMessage" class="mt-2"></div>

<script>
const completeBtn = document.getElementById('completeLessonBtn');
if (completeBtn && !completeBtn.disabled) {
    completeBtn.addEventListener('click', function() {
        let btn = this;
        btn.disabled = true;

        fetch("{{ route('student.learning.complete', ['course' => $course->id, 'lesson' => $lesson->id]) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('completeMessage').innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            btn.textContent = 'Completed';
            btn.classList.replace('btn-success', 'btn-secondary');
        })
        .catch(err => {
            console.error(err);
            document.getElementById('completeMessage').innerHTML = `<div class="alert alert-danger">Something went wrong.</div>`;
            btn.disabled = false;
        });
    });
}
</script>
