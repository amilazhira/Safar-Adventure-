@extends('layouts.auth')

@section('title', 'Lupa Password')
@section('eyebrow', 'Pemulihan akun')
@section('heading', 'Lupa password?')
@section('subheading', 'Masukkan email akunmu. Kami akan mengirim link untuk membuat password baru.')

@section('form')
<form method="POST" action="{{ route('password.email') }}">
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

    <button type="submit" class="btn btn-primary">Kirim link reset</button>

    <a href="{{ route('login') }}" class="btn btn-link-box">Kembali ke login</a>
</form>
@endsection
