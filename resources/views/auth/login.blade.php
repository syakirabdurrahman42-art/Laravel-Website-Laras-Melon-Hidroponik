@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card mx-auto" style="max-width: 380px">
    <div class="card-body">
        <h1 class="h4 mb-3">Login</h1>
        @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
            <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
            <button class="btn btn-success w-100">Masuk</button>
        </form>
    </div>
</div>
@endsection
