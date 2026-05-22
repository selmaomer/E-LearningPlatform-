@extends('layouts.master')

<title>@yield("title","Login")</title>

@section('front_content')


  <div class="container mt-5" data-layout="container">
    <div class="row flex-center min-vh-100 py-6">
      <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">

        <div class="card">
          <div class="card-body p-4 p-sm-5">

            <div class="row flex-between-center mb-3">
              <div class="col-auto">
                <h5>Log in</h5>
              </div>
              <div class="col-auto fs--1 text-600">
                or <a href="{{ route('auth.register') }}">Create an account</a>
              </div>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('auth.login.post') }}" novalidate>
              @csrf

              <div class="mb-3">
                <label class="form-label required-label" for="email">Email</label>
                <input
                  class="form-control"
                  type="email"
                  id="email"
                  name="email"
                  value="{{ old('email') }}"
                  placeholder="Email address"
                  required
                >
                <x-alert key="email"/>
              </div>

              <div class="mb-3">
                <label class="form-label required-label" for="password">Password</label>
                <input
                  class="form-control"
                  type="password"
                  id="password"
                  name="password"
                  placeholder="Password"
                  required
                >
                <x-alert key="password"/>
              </div>

              <div class="row flex-between-center mb-3">
                <div class="col-auto">
                  <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label mb-0" for="remember">Remember me</label>
                  </div>
                </div>

                <div class="col-auto">
@if (Route::has('password.request'))
    <a class="fs--1" href="{{ route('password.request') }}">Forgot Password?</a>
 @endif
                </div>
              </div>

              <div class="mb-3">
                <button class="btn btn-primary w-100 mt-3" type="submit">
                  Log in
                </button>
              </div>
            </form>

            <div class="position-relative mt-4">
              <hr>
              <div class="divider-content-center">or log in with</div>
            </div>

            <div class="row g-2 mt-2">
              <div class="col-sm-6">
                <a class="btn btn-outline-google-plus btn-sm w-100" href="#">
                  <span class="fab fa-google-plus-g me-2"></span> Google
                </a>
              </div>
              <div class="col-sm-6">
                <a class="btn btn-outline-facebook btn-sm w-100" href="#">
                  <span class="fab fa-facebook-square me-2"></span> Facebook
                </a>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
@endsection
