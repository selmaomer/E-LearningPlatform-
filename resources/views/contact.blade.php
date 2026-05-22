@extends('layouts.master')
@section('title', 'Home')
@section('front_content')

{{-- Hero-style contact section --}}
<div class="container-fluid" style="background: #f8f9fa; min-height: 100vh;">
    <div class="row justify-content-center" style="padding-top: 120px; padding-bottom: 60px;">
        <div class="col-md-6 col-lg-5">

            {{-- Card with subtle shadow --}}
            <div class="card shadow" style="border-radius: 12px;">
                <div class="card-header bg-primary text-white text-center">
                    <h2 class="mb-1">Contact Us</h2>
                    <p class="mb-0 small">Have questions? We’re here to help!</p>
                </div>

                <div class="card-body">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf

                        {{-- Name --}}
                        <div class="form-floating mb-3">
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                placeholder="Your Name"
                                value="{{ old('name') }}"
                            >
                            <label for="name">Name</label>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-floating mb-3">
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                id="email" 
                                placeholder="Your Email"
                                value="{{ old('email') }}"
                            >
                            <label for="email">Email</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Subject --}}
                        <div class="form-floating mb-3">
                            <input 
                                type="text" 
                                name="subject" 
                                class="form-control @error('subject') is-invalid @enderror" 
                                id="subject" 
                                placeholder="Subject"
                                value="{{ old('subject') }}"
                            >
                            <label for="subject">Subject</label>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea 
                                name="message" 
                                id="message" 
                                rows="6" 
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Write your message here..."
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Send Message
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
