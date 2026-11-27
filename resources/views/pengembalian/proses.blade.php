@extends('layouts.app')

@section('title', 'Proses Pengembalian')
@section('breadcrumb', 'Safar / Operasional / Pengembalian')
@section('subtitle', 'Periksa kondisi unit dan hitung denda sebelum menyelesaikan transaksi.')

@section('content')
<section class="card card-form">
    <div class="card-header">
        <div>
            <h2 class="card-title">{{ $booking->kode }} · {{ $booking->nama_pelanggan }}</h2>
            <p class="card-subtitle">{{ $booking->alat->nama }} · {{ $booking->jumlah }} unit</p>
        </div>
        <span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span>
    </div>

    <div class="detail-grid">
        <div>
            <p class="summary-label">Diambil</p>
            <p class="summary-value">{{ $booking->tanggal_ambil->format('d/m/Y · H:i') }}</p>
        </div>
        <div>
            <p class="summary-label">Jadwal kembali</p>
            <p class="summary-value">{{ $booking->tanggal_kembali->format('d/m/Y') }}</p>
        </div>
        <div>
            <p class="summary-label">Keterlambatan</p>
            <p class="summary-value {{ $hariTerlambat > 0 ? 'text-danger' : '' }}">
                {{ $hariTerlambat > 0 ? $hariTerlambat . ' hari' : 'Tepat waktu' }}
            </p>
        </div>
        <div>
            <p class="summary-label">Total sewa</p>
            <p class="summary-value">Rp {{ number_format($booking->total, 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('pengembalian.simpan', $booking) }}" class="form-section">
        @csrf
        @method('PATCH')

        <div class="form-grid">
            <div class="form-group">
                <label for="kondisi_kembali">Kondisi alat saat kembali</label>
                <select id="kondisi_kembali" name="kondisi_kembali" class="form-control @error('kondisi_kembali') is-invalid @enderror">
                    @foreach (\App\Models\Booking::KONDISI_KEMBALI as $item)
                        <option value="{{ $item }}" @selected(old('kondisi_kembali', 'Baik') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                @error('kondisi_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="denda">Denda (Rp)</label>
                <input type="number" id="denda" name="denda" min="0" step="1000" value="{{ old('denda', $dendaOtomatis) }}"
                       class="form-control @error('denda') is-invalid @enderror">
                <p class="form-hint">
                    @if ($hariTerlambat > 0)
                        Otomatis: {{ $hariTerlambat }} hari × Rp {{ number_format($booking->alat->harga_per_hari, 0, ',', '.') }} × {{ $booking->jumlah }} unit. Tambahkan jika ada kerusakan.
                    @else
                        Tidak ada denda keterlambatan. Isi jika ada kerusakan atau kehilangan.
                    @endif
                </p>
                @error('denda') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <label class="checkbox @error('sudah_diperiksa') is-invalid @enderror">
            <input type="checkbox" name="sudah_diperiksa" value="1" @checked(old('sudah_diperiksa'))>
            <span>Semua unit sudah diperiksa dan diterima kembali.</span>
        </label>
        @error('sudah_diperiksa') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="form-actions">
            <a href="{{ route('pengembalian.index') }}" class="btn btn-soft btn-auto">Batal</a>
            <button type="submit" class="btn btn-primary btn-auto">Selesaikan pengembalian</button>
        </div>
    </form>
</section>
@endsection
