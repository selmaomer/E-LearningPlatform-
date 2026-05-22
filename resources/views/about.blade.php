@extends('layouts.master')
@section('title', 'About Us')

@section('front_content')

<!-- Hero Section -->
<section class="bg-primary text-white py-5 mt-5">
    <div class="container text-center">
        <h1 class="fw-bold">About Our E-Learning Platform</h1>
        <p class="lead mt-3">
            Empowering learners everywhere with flexible, high-quality online education.
        </p>
    </div>
</section>

<!-- About Content -->
<section class="py-5 ">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h2 class="fw-bold mb-3">Who We Are</h2>
                <p class="text-muted">
                    Our E-Learning Platform is designed to make education accessible,
                    affordable, and engaging for everyone. Whether you're a student
                    looking to gain new skills or an instructor sharing your knowledge,
                    our system provides powerful tools to help you succeed.
                </p>

                <p class="text-muted">
                    We offer interactive courses, quizzes, certificates, and
                    personalized dashboards to enhance your learning experience.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="{{ asset('assets/img/about-learning.jpg') }}" 
                     class="img-fluid rounded shadow" 
                     alt="Online Learning">
            </div>

        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Our Mission</h2>
        <p class="text-muted w-75 mx-auto">
            To bridge the gap between knowledge and opportunity by providing
            high-quality digital learning experiences for students worldwide.
        </p>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">

            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Expert Instructors</h5>
                        <p class="text-muted">
                            Learn from experienced professionals and industry experts.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Flexible Learning</h5>
                        <p class="text-muted">
                            Study anytime, anywhere at your own pace.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Certificates</h5>
                        <p class="text-muted">
                            Earn certificates to showcase your achievements.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
