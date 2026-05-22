@extends('admin.dashboards.layouts.master')

@section('admin_content')
<h2>Edit User</h2>

<form method="POST" action="{{ route('admin.users.update',$user) }}" enctype="multipart/form-data">
@csrf @method('PUT')

@include('admin.users.partials.form', ['user' => $user])

<button class="btn btn-primary mt-3">Update User</button>
</form>
@endsection
