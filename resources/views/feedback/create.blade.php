@extends('layouts.app')

@section('title', 'Catat Feedback')
@section('breadcrumb', 'Safar / Pemilik & Admin / Feedback')
@section('subtitle', 'Simpan masukan yang disampaikan pelanggan lewat chat, telepon, atau langsung di toko.')

@section('content')
<section class="card card-form">
    <form method="POST" action="{{ route('feedback.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="booking_id">Booking terkait (opsional)</label>
                <select id="booking_id" name="booking_id" class="form-control @error('booking_id') is-invalid @enderror">
                    <option value="">Tanpa booking</option>
                    @foreach ($bookings as $booking)
                        <option value="{{ $booking->id }}" @selected(old('booking_id') == $booking->id)>
                            {{ $booking->kode }} · {{ $booking->nama_pelanggan }}
                        </option>
                    @endforeach
                </select>
                @error('booking_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nama_pelanggan">Nama pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                       class="form-control @error('nama_pelanggan') is-invalid @enderror" placeholder="Otomatis jika memilih booking">
                @error('nama_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group detail-full">
                <label for="isi">Isi feedback</label>
                <textarea id="isi" name="isi" rows="4" class="form-control form-textarea @error('isi') is-invalid @enderror"
                          placeholder="Tulis masukan pelanggan">{{ old('isi') }}</textarea>
                @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('feedback.index') }}" class="btn btn-soft btn-auto">Batal</a>
            <button type="submit" class="btn btn-primary btn-auto">Simpan feedback</button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const pilihBooking = document.getElementById('booking_id');
    const inputNama = document.getElementById('nama_pelanggan');

    function aturNama() {
        const dipilih = pilihBooking.value !== '';
        inputNama.readOnly = dipilih;
        if (dipilih) {
            inputNama.value = pilihBooking.selectedOptions[0].text.split('·')[1].trim();
        }
    }

    pilihBooking.addEventListener('change', aturNama);
    aturNama();
</script>
@endpush
