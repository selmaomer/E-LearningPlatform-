<div class="card p-3 mb-3">
    <h5>Question {{ $index + 1 }}</h5>
    <p>{{ $question->text }}</p>

    <p>Your Answer: {{ $answer->selectedOption->text }} 
        @if($answer->is_correct) ✅ @else ❌ @endif
    </p>

    <p>Correct Answer: {{ $question->correctOption->text }}</p>

    @if($question->explanation)
    <p><strong>Explanation:</strong> {{ $question->explanation }}</p>
    @endif
</div>
