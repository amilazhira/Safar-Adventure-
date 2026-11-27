@extends('layouts.app')

@section('title', $alat->exists ? 'Ubah Alat' : 'Tambah Alat')
@section('breadcrumb', 'Safar / Operasional / Data Alat')
@section('subtitle', $alat->exists ? 'Perbarui data, stok, dan kondisi unit.' : 'Masukkan alat baru ke inventaris.')

@section('content')
<section class="card card-form">
    <form method="POST" action="{{ $alat->exists ? route('alat.update', $alat) : route('alat.store') }}">
        @csrf
        @if ($alat->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="form-group">
                <label for="kode">Kode barang</label>
                <input type="text" id="kode" name="kode" value="{{ old('kode', $alat->kode) }}"
                       class="form-control @error('kode') is-invalid @enderror" placeholder="Contoh: TND-038-A">
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama barang</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $alat->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Tenda The North Face">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach (\App\Models\Alat::KATEGORI as $item)
                        <option value="{{ $item }}" @selected(old('kategori', $alat->kategori) === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="ukuran">Ukuran</label>
                <input type="text" id="ukuran" name="ukuran" value="{{ old('ukuran', $alat->ukuran) }}"
                       class="form-control @error('ukuran') is-invalid @enderror" placeholder="Contoh: 55L, M, 38">
                @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="stok_total">Stok total</label>
                <input type="number" id="stok_total" name="stok_total" min="0" value="{{ old('stok_total', $alat->stok_total) }}"
                       class="form-control @error('stok_total') is-invalid @enderror" placeholder="0">
                @error('stok_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="stok_tersedia">Stok tersedia</label>
                <input type="number" id="stok_tersedia" name="stok_tersedia" min="0" value="{{ old('stok_tersedia', $alat->stok_tersedia) }}"
                       class="form-control @error('stok_tersedia') is-invalid @enderror" placeholder="0">
                @error('stok_tersedia') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="harga_per_hari">Harga per hari (Rp)</label>
                <input type="number" id="harga_per_hari" name="harga_per_hari" min="0" step="1000" value="{{ old('harga_per_hari', $alat->harga_per_hari) }}"
                       class="form-control @error('harga_per_hari') is-invalid @enderror" placeholder="0">
                @error('harga_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi</label>
                <select id="kondisi" name="kondisi" class="form-control @error('kondisi') is-invalid @enderror">
                    @foreach (\App\Models\Alat::KONDISI as $item)
                        <option value="{{ $item }}" @selected(old('kondisi', $alat->kondisi ?? 'Baik') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                    @foreach (\App\Models\Alat::STATUS as $item)
                        <option value="{{ $item }}" @selected(old('status', $alat->status ?? 'Tersedia') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('alat.index') }}" class="btn btn-soft btn-auto">Batal</a>
            <button type="submit" class="btn btn-primary btn-auto">{{ $alat->exists ? 'Simpan perubahan' : 'Simpan alat' }}</button>
        </div>
    </form>

    @if ($alat->exists)
        <form method="POST" action="{{ route('alat.destroy', $alat) }}" class="form-delete"
              onsubmit="return confirm('Hapus alat ini? Data yang dihapus tidak bisa dikembalikan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-soft btn-auto">Hapus alat</button>
        </form>
    @endif
</section>
@endsection
