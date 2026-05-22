@extends('admin.dashboards.layouts.master')

@section('title', 'Edit Question')

@section('admin_content')
<div class="container">

    <h2 class="mb-4">Edit Question</h2>

    {{-- Back to quiz --}}
    <a href="{{ route('instructor.courses.quizzes.edit', [$course->id, $quiz->id]) }}" class="btn btn-secondary mb-3">
        ← Back to Quiz
    </a>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Edit Question Form --}}
    <form action="{{ route('instructor.courses.quizzes.questions.update', [$course->id, $quiz->id, $question->id]) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Question Text --}}
        <div class="mb-3">
            <label for="question_text" class="form-label">Question Text</label>
            <textarea name="question_text" id="question_text" rows="3" class="form-control" required>{{ old('question_text', $question->question) }}</textarea>
        </div>

        {{-- Points --}}
        <div class="mb-3">
            <label for="points" class="form-label">Points</label>
            <input type="number" name="points" id="points" class="form-control" min="1" value="{{ old('points', $question->points) }}" required>
        </div>

        <hr>

        <h5>Options</h5>

        <div id="options-container">
            @php
                $oldOptions = old('options', $question->options->pluck('text')->toArray());
                $correctOption = old('correct_option', $question->options->search(fn($opt) => $opt->is_correct));
            @endphp

            @foreach($oldOptions as $index => $text)
                <div class="mb-2 option-item d-flex align-items-center">
                    <input type="text" name="options[{{ $index }}]" class="form-control me-2" value="{{ $text }}" required>
                    <div class="form-check me-2">
                        <input class="form-check-input" type="radio" name="correct_option" value="{{ $index }}" {{ $correctOption == $index ? 'checked' : '' }}>
                        <label class="form-check-label">Correct</label>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-option">×</button>
                </div>
            @endforeach
        </div>

        {{-- Add Option Button --}}
        <button type="button" id="add-option" class="btn btn-primary btn-sm mt-2">Add Option</button>

        <hr>

        <button type="submit" class="btn btn-success">Update Question</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const optionsContainer = document.getElementById('options-container');
    const addOptionBtn = document.getElementById('add-option');

    // Add new option
    addOptionBtn.addEventListener('click', function () {
        const index = optionsContainer.children.length;
        const div = document.createElement('div');
        div.classList.add('mb-2', 'option-item', 'd-flex', 'align-items-center');

        div.innerHTML = `
            <input type="text" name="options[${index}]" class="form-control me-2" required>
            <div class="form-check me-2">
                <input class="form-check-input" type="radio" name="correct_option" value="${index}">
                <label class="form-check-label">Correct</label>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-option">×</button>
        `;
        optionsContainer.appendChild(div);
    });

    // Remove option
    optionsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-option')) {
            const optionItem = e.target.closest('.option-item');
            optionItem.remove();

            // Re-index options
            Array.from(optionsContainer.children).forEach((child, i) => {
                child.querySelector('input[type="text"]').name = `options[${i}]`;
                child.querySelector('input[type="radio"]').value = i;
            });
        }
    });
});
</script>
@endsection
