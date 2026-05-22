@extends('admin.dashboards.layouts.master')

@section('admin_content')
    <div class="container">
        <h2 class="mb-4">Create New User</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            @include('admin.users.partials.form')

            <div class="form-check mt-3">
                <input
                    type="checkbox"
                    name="send_email"
                    class="form-check-input"
                    id="send_email"
                    {{ old('send_email') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="send_email">Send welcome email</label>
            </div>

            <button class="btn btn-primary mt-4">Create User</button>
        </form>
    </div>
@endsection
