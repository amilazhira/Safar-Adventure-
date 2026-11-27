@extends('layouts.app')

@section('title', 'Audit Trail')
@section('breadcrumb', 'Safar / Pemilik & Admin')
@section('subtitle', 'Lacak aktivitas pengguna untuk keamanan dan transparansi.')

@section('content')
<section class="card">
    <h2 class="card-title">Riwayat aktivitas</h2>
    <p class="card-subtitle">Jejak perubahan untuk keamanan dan transparansi. Catatan ini tidak bisa diubah atau dihapus.</p>

    <form method="GET" action="{{ route('audit-trail.index') }}" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="filter-input" placeholder="Cari pengguna atau aktivitas">
        <select name="modul" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua modul</option>
            @foreach ($daftarModul as $item)
                <option value="{{ $item }}" @selected($modul === $item)>{{ $item }}</option>
            @endforeach
        </select>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Modul</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td data-label="Waktu">{{ $log->created_at->format('d/m/Y · H:i:s') }}</td>
                        <td data-label="Pengguna">{{ $log->nama_pengguna }}</td>
                        <td data-label="Aktivitas">{{ $log->aktivitas }}</td>
                        <td data-label="Modul">{{ $log->modul }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="table-empty">Belum ada aktivitas yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-bar">
        <p class="table-info">Menampilkan {{ $logs->count() }} dari {{ $logs->total() }} data</p>
        <div class="pagination-links">
            @if ($logs->previousPageUrl())
                <a href="{{ $logs->previousPageUrl() }}" class="btn btn-soft btn-sm btn-auto">Sebelumnya</a>
            @endif
            @if ($logs->nextPageUrl())
                <a href="{{ $logs->nextPageUrl() }}" class="btn btn-soft btn-sm btn-auto">Berikutnya</a>
            @endif
        </div>
    </div>

    @if ($cari || $modul)
        <a href="{{ route('audit-trail.index') }}" class="table-reset">Reset filter</a>
    @endif
</section>
@endsection
