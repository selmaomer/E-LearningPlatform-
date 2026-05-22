
@extends('admin.dashboards.layouts.master')
@section('title', $quiz->title)
@section('admin_content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>{{ $quiz->title }}</h3>
        @if($quiz->time_limit)
            <div id="timer" class="fs-5 text-danger">Time: {{ gmdate('i:s', $quiz->time_limit * 60) }}</div>
        @endif
    </div>

    <div class="row">
        <!-- LEFT: Question Area -->
        <div class="col-md-8">
            @foreach($quiz->questions as $key => $question)
                <div class="card p-3 mb-3 question-item" data-index="{{ $key }}" @if($key != 0) style="display:none;" @endif>
                    <h5>Question {{ $key + 1 }} of {{ $quiz->questions->count() }}</h5>
                    <p>{{ $question->question }}</p>

                    @if($question->options->count())
                        @foreach($question->options as $option)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="question_{{ $question->id }}" value="{{ $option->id }}">
                                <label class="form-check-label">{{ $option->text }}</label>
                            </div>
                        @endforeach
                    @else
                        <p class="text-danger">No options for this question</p>
                    @endif
                </div>
            @endforeach

            <div class="d-flex justify-content-between">
                <button class="btn btn-secondary" id="prev-btn" disabled>Previous</button>
                <button class="btn btn-secondary" id="next-btn">Next</button>
            </div>
        </div>

        <!-- RIGHT: Question Navigation -->
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <h6>Question Navigation</h6>
                <div class="d-flex flex-wrap" id="question-nav">
                    @foreach($quiz->questions as $key => $question)
                        <button class="btn btn-sm btn-outline-secondary m-1 question-btn" data-index="{{ $key }}">{{ $key + 1 }}</button>
                    @endforeach
                </div>
            </div>

            <button class="btn btn-danger w-100 mt-2" data-bs-toggle="modal" data-bs-target="#submitModal">Submit Quiz</button>
        </div>
    </div>
</div>

<!-- Submit Confirmation Modal -->
<div class="modal fade" id="submitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Submit Quiz</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to submit?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Go Back</button>
                <form method="POST" action="{{ route('student.quizzes.submit', $quiz) }}">
                    @csrf
                    <button class="btn btn-danger" type="submit">Submit Anyway</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentIndex = 0;
    const questions = document.querySelectorAll('.question-item');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const questionButtons = document.querySelectorAll('.question-btn');

    function showQuestion(index) {
        questions.forEach((q, i) => q.style.display = i === index ? 'block' : 'none');
        currentIndex = index;
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex === questions.length - 1;
    }

    prevBtn.addEventListener('click', () => {
        if(currentIndex > 0) showQuestion(currentIndex - 1);
    });

    nextBtn.addEventListener('click', () => {
        if(currentIndex < questions.length - 1) showQuestion(currentIndex + 1);
    });

    questionButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const index = parseInt(btn.dataset.index);
            showQuestion(index);
        });
    });

    // Initialize first question
    showQuestion(0);

    // Timer
    @if($quiz->time_limit)
    let timeLeft = {{ $quiz->time_limit * 60 }};
    const timer = document.getElementById('timer');

    setInterval(() => {
        if(timeLeft <= 0) return;
        timeLeft--;
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        timer.textContent = `Time: ${minutes}:${seconds.toString().padStart(2,'0')}`;
        if(timeLeft === 300) timer.classList.add('text-warning');
        if(timeLeft === 60) timer.classList.replace('text-warning','text-danger');
    }, 1000);
    @endif
});
</script>
@endpush
