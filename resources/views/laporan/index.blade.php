@extends('layouts.app')

@section('title', 'Laporan')
@section('breadcrumb', 'Safar / Pemilik & Admin')
@section('subtitle', 'Rekap penyewaan, keuangan, kondisi alat, dan pelanggan.')

@php
    $daftarLaporan = [
        'penyewaan' => ['Laporan Penyewaan', 'Rekap booking, durasi, dan status transaksi.'],
        'keuangan' => ['Laporan Keuangan', 'Rincian pemasukan, pengeluaran, dan saldo.'],
        'kondisi-alat' => ['Laporan Kondisi Alat', 'Stok tersedia, dicuci, dan dalam perbaikan.'],
        'pelanggan' => ['Laporan Pelanggan', 'Riwayat transaksi dan pelanggan aktif.'],
    ];
@endphp

@section('content')
<form method="GET" action="{{ route('laporan.index') }}" class="period-form">
    <select name="bulan" class="filter-select period-select" onchange="this.form.submit()">
        @foreach ($pilihanBulan as $pilihan)
            <option value="{{ $pilihan->format('Y-m') }}" @selected($pilihan->isSameMonth($bulan))>
                Periode · {{ $pilihan->locale('id')->translatedFormat('F Y') }}
            </option>
        @endforeach
    </select>
</form>

<div class="report-grid">
    @foreach ($daftarLaporan as $jenis => [$judul, $deskripsi])
        <section class="card report-card">
            <i data-lucide="file-text" class="report-icon"></i>
            <h2 class="card-title">{{ $judul }}</h2>
            <p class="card-subtitle">{{ $deskripsi }}</p>
            <p class="report-meta">{{ $ringkasan[$jenis] }}</p>
            <a href="{{ route('laporan.unduh', ['jenis' => $jenis, 'bulan' => $bulan->format('Y-m')]) }}" class="btn btn-soft">Unduh Laporan</a>
        </section>
    @endforeach
</div>
@endsection
