@extends('layouts.app')

@section('title', 'Pengambilan')
@section('breadcrumb', 'Safar / Operasional')
@section('subtitle', 'Konfirmasi kondisi alat dan serah terima kepada pelanggan.')

@section('content')
@if ($jumlahHariIni > 0 || $jumlahTerlambat > 0)
    <div class="alert alert-warning">
        {{ $jumlahHariIni }} pengambilan dijadwalkan hari ini{{ $jumlahTerlambat > 0 ? ", {$jumlahTerlambat} terlewat dari jadwal" : '' }}.
        Pastikan identitas pelanggan dan kondisi unit sudah diperiksa.
    </div>
@endif

<section class="card">
    <h2 class="card-title">Jadwal pengambilan</h2>
    <p class="card-subtitle">Periksa identitas pelanggan sebelum menyerahkan alat.</p>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Alat</th>
                    <th>Jadwal</th>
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
                        <td data-label="Jadwal">
                            <div>
                                <p class="cell-title">{{ $booking->tanggal_ambil->format('d/m/Y · H:i') }}</p>
                                @if ($booking->tanggal_ambil->lt(today()))
                                    <p class="cell-note text-danger">Terlewat dari jadwal</p>
                                @elseif ($booking->tanggal_ambil->isToday())
                                    <p class="cell-note text-primary">Hari ini</p>
                                @endif
                            </div>
                        </td>
                        <td data-label="Status"><span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span></td>
                        <td data-label="Tindakan">
                            <form method="POST" action="{{ route('pengambilan.konfirmasi', $booking) }}"
                                  onsubmit="return confirm('Identitas pelanggan dan kondisi unit sudah diperiksa?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary btn-sm btn-auto">Konfirmasi diambil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">Tidak ada booking yang menunggu pengambilan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-info">Menampilkan {{ $bookings->count() }} dari {{ $bookings->count() }} data</p>
</section>
@endsection
