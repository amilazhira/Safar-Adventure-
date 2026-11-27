@extends('layouts.auth')

@section('title', 'Login')
@section('eyebrow', 'Welcome back')
@section('heading', 'Log in to your account')
@section('subheading', 'Enter your email address and password to log in.')

@section('form')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="nama@email.com" autofocus>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Masukkan password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <a href="{{ route('password.request') }}" class="btn btn-link-box">Forgot password?</a>

    <button type="submit" class="btn btn-primary">Login</button>
</form>
@endsection
