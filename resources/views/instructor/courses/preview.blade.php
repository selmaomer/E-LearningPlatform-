@extends('admin.dashboards.layouts.master')

@section('title', 'Preview Quiz')

@section('admin_content')
<h2>Preview: {{ $quiz->title }}</h2>

<p>Passing score: {{ $quiz->passing_score }}%</p>
<p>Time limit: {{ $quiz->time_limit ?? 'No limit' }} min</p>

@foreach($quiz->questions as $question)
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Q{{ $loop->iteration }}:</strong> {{ $question->question_text }}</p>
            <ul>
                @foreach($question->options as $option)
                    <li>{{ $option->option_text }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endforeach
@endsection
