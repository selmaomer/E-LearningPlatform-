<div id="timer" class="fs-5 text-danger">
    Time: {{ gmdate('i:s', $time_limit * 60) }}
</div>

@push('scripts')
@if($time_limit)
<script>
    let timeLeft = {{ $time_limit * 60 }};
    const timer = document.getElementById('timer');

    const interval = setInterval(() => {
        if(timeLeft <= 0) {
            clearInterval(interval);
            timer.textContent = "⏰ Time's Up!";
            // Optionally auto-submit here
            return;
        }

        timeLeft--;
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        timer.textContent = `Time: ${minutes}:${seconds.toString().padStart(2,'0')}`;

        if(timeLeft === 300) timer.classList.replace('text-danger','text-warning');
        if(timeLeft === 60) timer.classList.replace('text-warning','text-danger');
    }, 1000);
</script>
@endif
@endpush
