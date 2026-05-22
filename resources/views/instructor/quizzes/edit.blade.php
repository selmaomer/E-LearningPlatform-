@extends('admin.dashboards.layouts.master')

@section('title', 'Edit Quiz')

@section('admin_content')
<div class="container-fluid">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $quiz->title }}</h2>
            <small class="text-muted">
                {{ $quiz->questions->count() }} Questions •
                {{ $quiz->questions->sum('points') }} Points
                @if($quiz->time_limit)
                    • {{ $quiz->time_limit }} min
                @endif
            </small>
        </div>

        <a href="{{ route('instructor.courses.quizzes.preview', [$quiz->course_id, $quiz->id]) }}" class="btn btn-outline-secondary">
            👁 Preview Quiz
        </a>
    </div>

    {{-- ================= QUIZ SETTINGS ================= --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">Quiz Settings</div>
        <div class="card-body">
            <form method="POST" action="{{ route('instructor.courses.quizzes.update', [$quiz->course_id, $quiz->id]) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $quiz->title }}" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Passing Score (%)</label>
                        <input type="number" name="passing_score" class="form-control"
                               value="{{ $quiz->passing_score }}" min="0" max="100">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Time Limit (minutes)</label>
                        <input type="number" name="time_limit" class="form-control" value="{{ $quiz->time_limit }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Attempts</label>
                        <input type="number" name="attempts" class="form-control" value="{{ $quiz->attempts }}" min="1">
                    </div>
                </div>
                <button class="btn btn-primary">Update Quiz</button>
            </form>
        </div>
    </div>

    {{-- ================= ADD QUESTION ================= --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">Add Question</div>
        <div class="card-body">

            <div class="mb-3 col-md-4">
                <label class="form-label">Question Type</label>
                <select id="questionType" class="form-select">
                    <option value="">-- Select Type --</option>
                    <option value="mcq">Multiple Choice</option>
                    <option value="true_false">True / False</option>
                </select>
            </div>

            {{-- ================= MCQ FORM ================= --}}
            <div id="mcqForm" class="d-none">
                <h6 class="fw-bold">Multiple Choice Question</h6>

                <form id="mcqQuestionForm" method="POST" action="{{ route('instructor.courses.quizzes.questions.store', [$quiz->course_id, $quiz->id]) }}">
                    @csrf

                    <div class="mb-3">
                        <textarea name="question_text" class="form-control" rows="3" placeholder="Enter your question" required></textarea>
                    </div>

                    <div id="mcqOptionsContainer">
                        @for($i = 0; $i < 2; $i++)
                            <div class="d-flex gap-2 mb-2 mcq-option">
                                <input type="radio" name="correct_option" value="{{ $i }}" {{ $i === 0 ? 'checked' : '' }} required>
                                <input type="text" name="options[]" class="form-control" placeholder="Option text" required>
                                <button type="button" class="btn btn-outline-danger btn-sm remove-option">×</button>
                            </div>
                        @endfor
                    </div>

                    <button type="button" id="addOptionBtn" class="btn btn-sm btn-outline-secondary mb-3">+ Add Option</button>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Points</label>
                        <input type="number" name="points" class="form-control" value="1" min="1" required>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Save Question</button>
                </form>
            </div>

            {{-- ================= TRUE/FALSE FORM ================= --}}
            <div id="tfForm" class="d-none">
                <h6 class="fw-bold">True / False Question</h6>

                <form id="tfQuestionForm" method="POST" action="{{ route('instructor.courses.quizzes.questions.store', [$quiz->course_id, $quiz->id]) }}">
                    @csrf

                    <div class="mb-3">
                        <textarea name="question_text" class="form-control" rows="3" placeholder="Enter your question" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correct Answer</label><br>
                        <label class="me-3">
                            <input type="radio" name="correct_answer" value="true" required> True
                        </label>
                        <label>
                            <input type="radio" name="correct_answer" value="false" required> False
                        </label>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Points</label>
                        <input type="number" name="points" class="form-control" value="1" min="1" required>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Save Question</button>
                </form>
            </div>

        </div>
    </div>

    {{-- ================= QUESTIONS LIST ================= --}}
    <div class="card">
        <div class="card-header fw-bold">
            Questions (Drag to reorder)
        </div>
        <div class="card-body">
            <ul id="questionsSortable" class="list-group">
                @forelse($quiz->questions as $question)
                    <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $question->id }}">
                        <div>
                            <span class="me-2 text-muted">☰</span>
                            {{ Str::limit(strip_tags($question->question), 80) }}<br>
                            <small class="text-muted">{{ strtoupper($question->type) }} • {{ $question->points }} pts</small>
                        </div>
                        <div class="d-flex gap-2">
<a href="{{ route('instructor.courses.quizzes.questions.edit', [$quiz->course_id, $quiz->id, $question->id]) }}"
   class="btn btn-sm btn-outline-primary">
   Edit
</a>
                            <form method="POST"
      action="{{ route('instructor.courses.quizzes.questions.destroy', [$quiz->course_id, $quiz->id, $question->id]) }}">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Delete</button>
</form>

                        </div>
                    </li>
                @empty
                    <p class="text-muted">No questions added yet.</p>
                @endforelse
            </ul>
        </div>
    </div>

</div>

{{-- ================= SCRIPTS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ================= Toggle forms =================
    const questionType = document.getElementById('questionType');
    const mcqForm = document.getElementById('mcqForm');
    const tfForm = document.getElementById('tfForm');

    questionType.addEventListener('change', function() {
        mcqForm.classList.add('d-none');
        tfForm.classList.add('d-none');

        if(this.value === 'mcq') mcqForm.classList.remove('d-none');
        if(this.value === 'true_false') tfForm.classList.remove('d-none');
    });

    // ================= MCQ Dynamic Options =================
    let optionIndex = 2; // next option index
    const mcqOptionsContainer = document.getElementById('mcqOptionsContainer');
    document.getElementById('addOptionBtn').addEventListener('click', function() {
        const div = document.createElement('div');
        div.classList.add('d-flex','gap-2','mb-2','mcq-option');
        div.innerHTML = `
            <input type="radio" name="correct_option" value="${optionIndex}" required>
            <input type="text" name="options[]" class="form-control" placeholder="Option text" required>
            <button type="button" class="btn btn-outline-danger btn-sm remove-option">×</button>
        `;
        mcqOptionsContainer.appendChild(div);
        optionIndex++;
    });

    // Remove option and keep one checked
    mcqOptionsContainer.addEventListener('click', function(e){
        if(e.target.classList.contains('remove-option')){
            const div = e.target.closest('.mcq-option');
            div.remove();

            const radios = mcqOptionsContainer.querySelectorAll('input[type="radio"]');
            if([...radios].every(r=>!r.checked) && radios.length>0){
                radios[0].checked = true;
            }
        }
    });

    // ================= Sortable Questions =================
    new Sortable(document.getElementById('questionsSortable'), {
        animation: 150,
        handle: 'span',
        onEnd: function () {
            let order = [];
            document.querySelectorAll('#questionsSortable li')
                .forEach(li => order.push(li.dataset.id));

            fetch("{{ route('instructor.courses.quizzes.questions.reorder', [$quiz->course_id, $quiz->id]) }}", {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                body: JSON.stringify({ order })
            });
        }
    });

});
</script>
@endsection
