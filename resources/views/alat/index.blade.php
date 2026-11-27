@extends('layouts.app')

@section('title', 'Data Alat')
@section('breadcrumb', 'Safar / Operasional')
@section('subtitle', 'Kelola stok, harga sewa, dan kondisi unit alat gunung.')

@section('content')
<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Inventaris alat</h2>
            <p class="card-subtitle">Stok tersedia, ukuran, dan kondisi setiap unit.</p>
        </div>
        <a href="{{ route('alat.create') }}" class="btn btn-primary btn-sm btn-auto">Tambah Alat</a>
    </div>

    <form method="GET" action="{{ route('alat.index') }}" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="filter-input" placeholder="Cari kode atau nama alat">
        <select name="kategori" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach ($daftarKategori as $item)
                <option value="{{ $item }}" @selected($kategori === $item)>{{ $item }}</option>
            @endforeach
        </select>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Brg</th>
                    <th>Nama Brg</th>
                    <th>Kategori</th>
                    <th>Ukuran</th>
                    <th>Stok</th>
                    <th>Harga/hari</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alats as $alat)
                    <tr>
                        <td data-label="Kode Brg">{{ $alat->kode }}</td>
                        <td data-label="Nama Brg">
                            <div>
                                <p class="cell-title">{{ $alat->nama }}</p>
                                <p class="cell-note">{{ $alat->kondisi }}</p>
                            </div>
                        </td>
                        <td data-label="Kategori">{{ $alat->kategori }}</td>
                        <td data-label="Ukuran">{{ $alat->ukuran ?: '-' }}</td>
                        <td data-label="Stok">{{ $alat->stok_tersedia }}/{{ $alat->stok_total }}</td>
                        <td data-label="Harga/hari">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</td>
                        <td data-label="Status"><span class="badge {{ $alat->badgeClass() }}">{{ $alat->status }}</span></td>
                        <td data-label="Tindakan">
                            <a href="{{ route('alat.edit', $alat) }}" class="btn btn-soft btn-sm btn-action">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="table-empty">Tidak ada alat yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-info">Menampilkan {{ $alats->count() }} dari {{ $totalData }} data</p>

    @if ($cari || $kategori)
        <a href="{{ route('alat.index') }}" class="table-reset">Reset filter</a>
    @endif
</section>
@endsection
