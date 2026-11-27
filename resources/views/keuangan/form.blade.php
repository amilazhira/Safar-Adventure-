@extends('layouts.app')

@section('title', $transaksi->exists ? 'Ubah Transaksi' : 'Catat Transaksi')
@section('breadcrumb', 'Safar / Pemilik & Admin / Keuangan')
@section('subtitle', $transaksi->exists ? "Perbarui transaksi {$transaksi->kode}." : 'Catat pengeluaran atau pemasukan di luar booking.')

@section('content')
<section class="card card-form">
    <form method="POST" action="{{ $transaksi->exists ? route('keuangan.update', $transaksi) : route('keuangan.store') }}">
        @csrf
        @if ($transaksi->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="form-group">
                <label for="jenis">Jenis</label>
                <select id="jenis" name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                    @foreach (array_keys(\App\Models\Transaksi::KATEGORI) as $item)
                        <option value="{{ $item }}" @selected(old('jenis', $transaksi->jenis) === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
                        data-terpilih="{{ old('kategori', $transaksi->kategori) }}"></select>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="datetime-local" id="tanggal" name="tanggal"
                       value="{{ old('tanggal', $transaksi->tanggal?->format('Y-m-d\TH:i')) }}"
                       class="form-control @error('tanggal') is-invalid @enderror">
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nominal">Nominal (Rp)</label>
                <input type="number" id="nominal" name="nominal" min="1" step="1000" value="{{ old('nominal', $transaksi->nominal) }}"
                       class="form-control @error('nominal') is-invalid @enderror" placeholder="0">
                @error('nominal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group detail-full">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $transaksi->keterangan) }}"
                       class="form-control @error('keterangan') is-invalid @enderror" placeholder="Contoh: Laundry jaket dan sleeping bag">
                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('keuangan.index') }}" class="btn btn-soft btn-auto">Batal</a>
            <button type="submit" class="btn btn-primary btn-auto">{{ $transaksi->exists ? 'Simpan perubahan' : 'Simpan transaksi' }}</button>
        </div>
    </form>

    @if ($transaksi->exists)
        <form method="POST" action="{{ route('keuangan.destroy', $transaksi) }}" class="form-delete"
              onsubmit="return confirm('Hapus transaksi ini? Data yang dihapus tidak bisa dikembalikan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-soft btn-auto">Hapus transaksi</button>
        </form>
    @endif
</section>
@endsection

@push('scripts')
<script>
    const daftarKategori = @json(\App\Models\Transaksi::KATEGORI);
    const pilihJenis = document.getElementById('jenis');
    const pilihKategori = document.getElementById('kategori');

    function isiKategori() {
        const terpilih = pilihKategori.value || pilihKategori.dataset.terpilih;
        pilihKategori.innerHTML = '';
        daftarKategori[pilihJenis.value].forEach((kategori) => {
            pilihKategori.add(new Option(kategori, kategori, false, kategori === terpilih));
        });
    }

    pilihJenis.addEventListener('change', isiKategori);
    isiKategori();
</script>
@endpush
