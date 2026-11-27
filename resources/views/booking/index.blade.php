@extends('layouts.app')

@section('title', 'Daftar Booking')
@section('breadcrumb', 'Safar / Operasional')
@section('subtitle', 'Pantau seluruh booking dan status penyewaan pelanggan.')

@section('content')
<section class="card">
    <h2 class="card-title">Seluruh booking</h2>
    <p class="card-subtitle">Kelola jadwal dan status penyewaan pelanggan.</p>

    <nav class="tabs">
        @foreach ($daftarTab as $item)
            <a href="{{ route('booking.index', ['tab' => $item]) }}" class="tab {{ $tab === $item ? 'active' : '' }}">
                {{ ucfirst($item) }}
            </a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('booking.index') }}" class="filter-bar">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="cari" value="{{ $cari }}" class="filter-input" placeholder="Cari kode atau pelanggan">
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach ($daftarStatus as $item)
                <option value="{{ $item }}" @selected($status === $item)>{{ $item }}</option>
            @endforeach
        </select>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Alat</th>
                    <th>Pengambilan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td data-label="Kode Booking">{{ $booking->kode }}</td>
                        <td data-label="Pelanggan">
                            <div>
                                <p class="cell-title">{{ $booking->nama_pelanggan }}</p>
                                <p class="cell-note">{{ $booking->telepon }}</p>
                            </div>
                        </td>
                        <td data-label="Alat">{{ $booking->alat->nama }} - {{ $booking->jumlah }}</td>
                        <td data-label="Pengambilan">{{ $booking->tanggal_ambil->format('d/m/Y · H:i') }}</td>
                        <td data-label="Total">Rp {{ number_format($booking->total, 0, ',', '.') }}</td>
                        <td data-label="Status"><span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span></td>
                        <td data-label="Tindakan">
                            <a href="{{ route('booking.show', $booking) }}" class="btn btn-soft btn-sm btn-action">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="table-empty">Tidak ada booking yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-info">Menampilkan {{ $bookings->count() }} dari {{ $totalData }} data</p>

    @if ($cari || $status || $tab !== 'semua')
        <a href="{{ route('booking.index') }}" class="table-reset">Reset filter</a>
    @endif
</section>
@endsection
