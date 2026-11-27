@extends('layouts.app')

@section('title', $feedback->sudahDibalas() ? 'Detail Feedback' : 'Balas Feedback')
@section('breadcrumb', 'Safar / Pemilik & Admin / Feedback')
@section('subtitle', 'Tanggapi masukan pelanggan dan catat tindak lanjutnya.')

@section('content')
<section class="card card-form">
    <div class="card-header">
        <div>
            <h2 class="card-title">{{ $feedback->nama_pelanggan }}</h2>
            <p class="card-subtitle">
                {{ $feedback->created_at->format('d/m/Y') }}
                @if ($feedback->booking)
                    · {{ $feedback->booking->kode }} · {{ $feedback->booking->alat->nama }}
                @endif
            </p>
        </div>
        <span class="badge {{ $feedback->sudahDibalas() ? 'badge-success' : 'badge-info' }}">{{ $feedback->status() }}</span>
    </div>

    <blockquote class="quote">{{ $feedback->isi }}</blockquote>

    <form method="POST" action="{{ route('feedback.simpan-balasan', $feedback) }}" class="form-section">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label for="balasan">Balasan</label>
            <textarea id="balasan" name="balasan" rows="4" class="form-control form-textarea @error('balasan') is-invalid @enderror"
                      placeholder="Contoh: Terima kasih, minggu depan kami tambah ukuran 42 dan 43.">{{ old('balasan', $feedback->balasan) }}</textarea>
            @if ($feedback->dibalas_pada)
                <p class="form-hint">Dibalas {{ $feedback->dibalas_pada->format('d/m/Y · H:i') }}</p>
            @endif
            @error('balasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('feedback.index') }}" class="btn btn-soft btn-auto">Kembali</a>
            <button type="submit" class="btn btn-primary btn-auto">{{ $feedback->sudahDibalas() ? 'Perbarui balasan' : 'Kirim balasan' }}</button>
        </div>
    </form>

    <form method="POST" action="{{ route('feedback.destroy', $feedback) }}" class="form-delete"
          onsubmit="return confirm('Hapus feedback ini? Data yang dihapus tidak bisa dikembalikan.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger-soft btn-auto">Hapus feedback</button>
    </form>
</section>
@endsection
