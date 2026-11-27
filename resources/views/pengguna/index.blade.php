@extends('layouts.app')

@section('title', 'Akun Pengguna')
@section('breadcrumb', 'Safar / Pemilik & Admin')
@section('subtitle', 'Atur akses petugas dan administrator sistem.')

@section('content')
<a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-auto page-action">Tambah Pengguna</a>

<section class="card">
    <h2 class="card-title">Pengguna & akses</h2>
    <p class="card-subtitle">Kelola peran dan akses operasional toko.</p>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penggunas as $pengguna)
                    <tr>
                        <td data-label="ID">{{ $pengguna->kodePengguna() }}</td>
                        <td data-label="Nama">
                            {{ $pengguna->name }}
                            @if ($pengguna->is(auth()->user()))
                                <span class="cell-note">(kamu)</span>
                            @endif
                        </td>
                        <td data-label="Email">{{ $pengguna->email }}</td>
                        <td data-label="Peran">{{ $pengguna->namaPeran() }}</td>
                        <td data-label="Status">
                            <span class="badge {{ $pengguna->aktif ? 'badge-success' : 'badge-muted' }}">{{ $pengguna->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td data-label="Tindakan">
                            <a href="{{ route('pengguna.edit', $pengguna) }}" class="btn btn-soft btn-sm btn-action">Ubah</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="table-info">Menampilkan {{ $penggunas->count() }} dari {{ $penggunas->count() }} data</p>
</section>
@endsection
