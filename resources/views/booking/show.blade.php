@extends('layouts.app')

@section('title', 'Detail Booking')
@section('breadcrumb', 'Safar / Operasional / Daftar Booking')
@section('subtitle', 'Rincian penyewaan dan data pelanggan.')

@section('content')
<section class="card card-form">
    <div class="card-header">
        <div>
            <h2 class="card-title">{{ $booking->kode }}</h2>
            <p class="card-subtitle">Dibuat {{ $booking->created_at->format('d/m/Y · H:i') }}</p>
        </div>
        <span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span>
    </div>

    <div class="detail-grid">
        <div>
            <p class="summary-label">Pelanggan</p>
            <p class="summary-value">{{ $booking->nama_pelanggan }}</p>
        </div>
        <div>
            <p class="summary-label">Nomor telepon</p>
            <p class="summary-value">{{ $booking->telepon }}</p>
        </div>
        <div>
            <p class="summary-label">Alat</p>
            <p class="summary-value">{{ $booking->alat->kode }} · {{ $booking->alat->nama }}</p>
        </div>
        <div>
            <p class="summary-label">Jumlah</p>
            <p class="summary-value">{{ $booking->jumlah }} unit</p>
        </div>
        <div>
            <p class="summary-label">Pengambilan</p>
            <p class="summary-value">{{ $booking->tanggal_ambil->format('d/m/Y · H:i') }}</p>
        </div>
        <div>
            <p class="summary-label">Tanggal kembali</p>
            <p class="summary-value">{{ $booking->tanggal_kembali->format('d/m/Y') }}</p>
        </div>
        <div>
            <p class="summary-label">Durasi sewa</p>
            <p class="summary-value">{{ $durasi }} hari</p>
        </div>
        <div>
            <p class="summary-label">Total</p>
            <p class="summary-total">Rp {{ number_format($booking->total, 0, ',', '.') }}</p>
        </div>
        @if ($booking->status === \App\Models\Booking::SELESAI && $booking->dikembalikan_pada)
            <div>
                <p class="summary-label">Dikembalikan</p>
                <p class="summary-value">{{ $booking->dikembalikan_pada->format('d/m/Y · H:i') }}</p>
            </div>
            <div>
                <p class="summary-label">Kondisi saat kembali</p>
                <p class="summary-value">{{ $booking->kondisi_kembali }}</p>
            </div>
            <div>
                <p class="summary-label">Denda</p>
                <p class="summary-value">Rp {{ number_format($booking->denda, 0, ',', '.') }}</p>
            </div>
        @endif
        <div class="detail-full">
            <p class="summary-label">Catatan</p>
            <p class="summary-value">{{ $booking->catatan ?: '-' }}</p>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('booking.index') }}" class="btn btn-soft btn-auto">Kembali</a>
    </div>

    @if ($booking->status === \App\Models\Booking::DIBOOKING)
        <form method="POST" action="{{ route('booking.destroy', $booking) }}" class="form-delete"
              onsubmit="return confirm('Batalkan booking ini? Stok alat akan dikembalikan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-soft btn-auto">Batalkan booking</button>
        </form>
    @endif
</section>
@endsection
