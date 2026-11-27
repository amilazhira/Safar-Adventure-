@extends('layouts.app')

@section('title', $pengguna->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('breadcrumb', 'Safar / Pemilik & Admin / Akun Pengguna')
@section('subtitle', $pengguna->exists ? "Perbarui akses {$pengguna->name}." : 'Buat akun baru untuk petugas atau admin.')

@php
    $akunSendiri = $pengguna->exists && $pengguna->is(auth()->user());
@endphp

@section('content')
<section class="card card-form">
    <form method="POST" action="{{ $pengguna->exists ? route('pengguna.update', $pengguna) : route('pengguna.store') }}">
        @csrf
        @if ($pengguna->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $pengguna->name) }}"
                       class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="nama@safar.id">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="role">Peran</label>
                <select id="role" name="role" class="form-control @error('role') is-invalid @enderror">
                    @foreach (\App\Models\User::PERAN as $nilai => $label)
                        <option value="{{ $nilai }}" @selected(old('role', $pengguna->role) === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($akunSendiri)
                    <p class="form-hint">Peran akunmu sendiri tidak bisa diturunkan.</p>
                @endif
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Status</label>
                <label class="checkbox checkbox-field">
                    <input type="hidden" name="aktif" value="0">
                    <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $pengguna->aktif))>
                    <span>Akun aktif dan bisa login</span>
                </label>
            </div>

            <div class="form-group">
                <label for="password">{{ $pengguna->exists ? 'Password baru' : 'Password' }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="{{ $pengguna->exists ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter' }}">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Ulangi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                       class="form-control" placeholder="Ketik ulang password">
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('pengguna.index') }}" class="btn btn-soft btn-auto">Batal</a>
            <button type="submit" class="btn btn-primary btn-auto">{{ $pengguna->exists ? 'Simpan perubahan' : 'Simpan pengguna' }}</button>
        </div>
    </form>

    @if ($pengguna->exists && ! $akunSendiri)
        <form method="POST" action="{{ route('pengguna.destroy', $pengguna) }}" class="form-delete"
              onsubmit="return confirm('Hapus akun ini? Pengguna tidak akan bisa login lagi.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-soft btn-auto">Hapus pengguna</button>
        </form>
    @endif
</section>
@endsection
