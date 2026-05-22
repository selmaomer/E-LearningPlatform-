@extends('layouts.master')

@section('title', 'Register')

@section('front_content')

<div class="container" data-layout="container">
    <script>
        var isFluid = JSON.parse(localStorage.getItem('isFluid'));
        if (isFluid) {
            var container = document.querySelector('[data-layout]');
            container.classList.remove('container');
            container.classList.add('container-fluid');
        }
    </script>

    <div class="row flex-center min-vh-100 py-6">
        <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">

            <div class="card shadow">
                <div class="card-body p-4 p-sm-5">

                    <div class="row flex-between-center mb-2">
                        <div class="col-auto">
                            <h5>Register</h5>
                        </div>
                        <div class="col-auto fs--1 text-600">
                            <span>Have an account?</span>
                            <span><a href="{{route('auth.login')}}">Login</a></span>
                        </div>
                    </div>

                    <form action="{{ route('auth.register.post') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <input class="form-control" type="text" name="name" placeholder="Name" />
                            <x-alert key="name"/>
                        </div>

                        <div class="mb-3">
                            <input class="form-control" type="email" name="email" placeholder="Email address" />
                            <x-alert key="email"/>
                        </div>

                        <div class="mb-3">
                            <input class="form-control" type="text" name="phone" placeholder="Phone" />
                            <x-alert key="phone"/>
                        </div>

                        <div class="row gx-2">
                            <div class="mb-3 col-sm-6">
                                <input class="form-control" type="password" name="password" placeholder="Password" />
                                <x-alert key="password"/>
                            </div>
                            <div class="mb-3 col-sm-6">
                                <input class="form-control" type="password" name="password_confirmation" placeholder="Confirm Password" />
                                <x-alert key="password_confirmation"/>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="basic-register-checkbox" required />
                            <label class="form-label" for="basic-register-checkbox">
                                I accept the <a href="#">terms</a> and <a href="#">privacy policy</a>
                            </label>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary w-100 mt-3" type="submit">
                                Register
                            </button>
                        </div>

                    </form>

                    <div class="position-relative mt-4">
                        <hr />
                        <div class="text-center small text-muted">or register with</div>
                    </div>

                    <div class="row g-2 mt-2">
                        <div class="col-sm-6">
                            <a class="btn btn-outline-danger btn-sm w-100" href="#">
                                Google
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="btn btn-outline-primary btn-sm w-100" href="#">
                                Facebook
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
