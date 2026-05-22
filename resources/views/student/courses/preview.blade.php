@extends('admin.dashboards.layouts.master') 
@section('title', 'Preview Courses')
@section('admin_content')
<div class="container">
    <h1>{{ $course->title }}</h1>
    <p>{{ $course->short_description }}</p>
    <!-- Add your course preview layout here -->
</div>
@endsection
