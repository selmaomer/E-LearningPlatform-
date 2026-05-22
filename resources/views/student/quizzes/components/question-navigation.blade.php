<div class="d-flex flex-wrap" id="question-nav">
    @foreach($questions as $key => $question)
        @php
            $btnClass = 'btn-outline-secondary';
            if(isset($answered[$key]) && $answered[$key]) $btnClass = 'btn-success';
            if($currentIndex === $key) $btnClass = 'btn-primary';
        @endphp
        <button class="btn btn-sm m-1 {{ $btnClass }} question-btn" data-index="{{ $key }}">
            {{ $key+1 }}
        </button>
    @endforeach
</div>
