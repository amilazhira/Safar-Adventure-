@extends('layouts.app')

@section('title', 'Pengembalian')
@section('breadcrumb', 'Safar / Operasional')
@section('subtitle', 'Periksa keterlambatan, kondisi alat, dan selesaikan transaksi.')

@section('content')
@if ($jumlahTerlambat > 0)
    <div class="alert alert-warning">
        {{ $jumlahTerlambat }} booking melewati tanggal kembali. Hubungi pelanggan dan hitung dendanya saat diproses.
    </div>
@endif

<section class="card">
    <h2 class="card-title">Antrean pengembalian</h2>
    <p class="card-subtitle">Periksa kondisi setiap unit sebelum menyelesaikan transaksi.</p>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Alat</th>
                    <th>Jadwal kembali</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td data-label="Kode Booking">
                            <a href="{{ route('booking.show', $booking) }}" class="cell-link">{{ $booking->kode }}</a>
                        </td>
                        <td data-label="Pelanggan">
                            <div>
                                <p class="cell-title">{{ $booking->nama_pelanggan }}</p>
                                <p class="cell-note">{{ $booking->telepon }}</p>
                            </div>
                        </td>
                        <td data-label="Alat">{{ $booking->alat->nama }} - {{ $booking->jumlah }}</td>
                        <td data-label="Jadwal kembali">
                            <div>
                                <p class="cell-title">{{ $booking->tanggal_kembali->format('d/m/Y') }}</p>
                                @if ($booking->hariTerlambat() > 0)
                                    <p class="cell-note text-danger">Terlambat {{ $booking->hariTerlambat() }} hari</p>
                                @elseif ($booking->tanggal_kembali->isToday())
                                    <p class="cell-note text-primary">Hari ini</p>
                                @endif
                            </div>
                        </td>
                        <td data-label="Status"><span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span></td>
                        <td data-label="Tindakan">
                            <a href="{{ route('pengembalian.proses', $booking) }}" class="btn btn-primary btn-sm btn-auto">Proses kembali</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">Tidak ada alat yang sedang disewa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-info">Menampilkan {{ $bookings->count() }} dari {{ $bookings->count() }} data</p>
</section>
@endsection
