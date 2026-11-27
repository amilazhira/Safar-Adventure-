@extends('layouts.app')

@section('title', 'Hasil Pencarian')
@section('breadcrumb', 'Safar / Pencarian')
@section('subtitle', $kata === '' ? 'Ketik kode booking, nama pelanggan, nomor telepon, atau nama alat di kolom cari.' : "Hasil untuk \"{$kata}\" · {$bookings->count()} booking, {$alats->count()} alat")

@section('content')
@if ($kata !== '')
    <section class="card search-section">
        <h2 class="card-title">Booking</h2>
        <p class="card-subtitle">Dicocokkan dengan kode booking, nama pelanggan, dan nomor telepon.</p>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Alat</th>
                        <th>Pengambilan</th>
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
                            <td data-label="Status"><span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span></td>
                            <td data-label="Tindakan">
                                <a href="{{ route('booking.show', $booking) }}" class="btn btn-soft btn-sm btn-action">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tidak ada booking yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title">Alat</h2>
        <p class="card-subtitle">Dicocokkan dengan kode, nama, dan kategori alat.</p>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Brg</th>
                        <th>Nama Brg</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alats as $alat)
                        <tr>
                            <td data-label="Kode Brg">{{ $alat->kode }}</td>
                            <td data-label="Nama Brg">{{ $alat->nama }}</td>
                            <td data-label="Kategori">{{ $alat->kategori }}</td>
                            <td data-label="Stok">{{ $alat->stok_tersedia }}/{{ $alat->stok_total }}</td>
                            <td data-label="Status"><span class="badge {{ $alat->badgeClass() }}">{{ $alat->status }}</span></td>
                            <td data-label="Tindakan">
                                <a href="{{ route('alat.edit', $alat) }}" class="btn btn-soft btn-sm btn-action">Ubah</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tidak ada alat yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endif
@endsection
