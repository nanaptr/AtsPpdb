@extends('layouts.app')

@section('content')
<h2>Register</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.post') }}">
    @csrf
    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password">
    </div>
    <div class="mb-3">
        <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password">
    </div>
    <button type="submit" class="btn btn-success">Register</button>
</form>
@endsection
