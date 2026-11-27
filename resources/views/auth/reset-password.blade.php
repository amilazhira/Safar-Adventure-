@extends('layouts.auth')

@section('title', 'Buat Password Baru')
@section('eyebrow', 'Pemulihan akun')
@section('heading', 'Buat password baru')
@section('subheading', 'Password baru minimal 6 karakter. Setelah disimpan, kamu bisa langsung login.')

@section('form')
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
               class="form-control @error('email') is-invalid @enderror" readonly>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password baru</label>
        <input type="password" id="password" name="password" autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Minimal 6 karakter" autofocus>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Ulangi password baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
               class="form-control" placeholder="Ketik ulang password">
    </div>

    <button type="submit" class="btn btn-primary">Simpan password baru</button>

    <a href="{{ route('login') }}" class="btn btn-link-box">Kembali ke login</a>
</form>
@endsection
