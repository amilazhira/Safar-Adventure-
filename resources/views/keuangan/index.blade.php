@extends('layouts.app')

@section('title', 'Keuangan')
@section('breadcrumb', 'Safar / Pemilik & Admin')
@section('subtitle', 'Pantau pemasukan, pengeluaran, dan arus kas penyewaan.')

@section('content')
<div class="stat-grid stat-grid-3">
    <div class="stat-card stat-card-accent">
        <p class="stat-label">Pemasukan bulan ini</p>
        <p class="stat-value">Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
        <p class="stat-note">
            {{ $perubahanPemasukan === null ? 'Belum ada data bulan lalu' : ($perubahanPemasukan >= 0 ? '+' : '') . $perubahanPemasukan . '% dari bulan lalu' }}
        </p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Pengeluaran</p>
        <p class="stat-value">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
        <p class="stat-note">{{ $persenPengeluaran === null ? 'Belum ada pemasukan' : $persenPengeluaran . '% dari pemasukan' }}</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Saldo bersih</p>
        <p class="stat-value {{ $saldo < 0 ? 'text-danger' : '' }}">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
        <p class="stat-note">Per {{ now()->format('d/m/Y') }}</p>
    </div>
</div>

<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Transaksi terbaru</h2>
            <p class="card-subtitle">Pemasukan dari booking tercatat otomatis saat pengembalian selesai.</p>
        </div>
        <a href="{{ route('keuangan.create') }}" class="btn btn-primary btn-sm btn-auto">Catat Transaksi</a>
    </div>

    <nav class="tabs tabs-3">
        <a href="{{ route('keuangan.index') }}" class="tab {{ $jenis === null ? 'active' : '' }}">Semua</a>
        <a href="{{ route('keuangan.index', ['jenis' => 'Pemasukan']) }}" class="tab {{ $jenis === 'Pemasukan' ? 'active' : '' }}">Pemasukan</a>
        <a href="{{ route('keuangan.index', ['jenis' => 'Pengeluaran']) }}" class="tab {{ $jenis === 'Pengeluaran' ? 'active' : '' }}">Pengeluaran</a>
    </nav>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Nominal</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $transaksi)
                    <tr>
                        <td data-label="Kode">{{ $transaksi->kode }}</td>
                        <td data-label="Tanggal">{{ $transaksi->tanggal->format('d/m/Y · H:i') }}</td>
                        <td data-label="Keterangan">{{ $transaksi->keterangan }}</td>
                        <td data-label="Kategori">{{ $transaksi->kategori }}</td>
                        <td data-label="Nominal" class="{{ $transaksi->jenis === 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                            {{ $transaksi->jenis === 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                        </td>
                        <td data-label="Tindakan">
                            @if ($transaksi->otomatis())
                                <a href="{{ route('booking.show', $transaksi->booking_id) }}" class="badge badge-muted badge-link">Otomatis</a>
                            @else
                                <a href="{{ route('keuangan.edit', $transaksi) }}" class="btn btn-soft btn-sm btn-action">Ubah</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-bar">
        <p class="table-info">Menampilkan {{ $transaksis->count() }} dari {{ $transaksis->total() }} data</p>
        <div class="pagination-links">
            @if ($transaksis->previousPageUrl())
                <a href="{{ $transaksis->previousPageUrl() }}" class="btn btn-soft btn-sm btn-auto">Sebelumnya</a>
            @endif
            @if ($transaksis->nextPageUrl())
                <a href="{{ $transaksis->nextPageUrl() }}" class="btn btn-soft btn-sm btn-auto">Berikutnya</a>
            @endif
        </div>
    </div>
</section>
@endsection
