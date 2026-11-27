@extends('layouts.app')

@section('title', 'Booking Cepat')
@section('breadcrumb', 'Safar / Operasional')
@section('subtitle', 'Cek alat, pilih unit, lalu kunci booking pelanggan dalam satu langkah.')

@section('content')
<form method="POST" action="{{ route('booking-cepat.store') }}" class="booking-layout">
    @csrf

    <div class="booking-steps">
        <section class="card">
            <h2 class="card-title">1 Pilih alat dan tanggal</h2>
            <p class="card-subtitle">Pastikan kebutuhan pelanggan dan jadwal sewa sudah benar.</p>

            <div class="form-group">
                <label for="alat_id">Pilih alat</label>
                <select id="alat_id" name="alat_id" class="form-control @error('alat_id') is-invalid @enderror">
                    <option value="">Cari nama atau kode alat</option>
                    @foreach ($alats as $alat)
                        <option value="{{ $alat->id }}" @selected(old('alat_id') == $alat->id)>
                            {{ $alat->kode }} · {{ $alat->nama }} ({{ $alat->ukuran }}) · sisa {{ $alat->stok_tersedia }}
                        </option>
                    @endforeach
                </select>
                @error('alat_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="ukuran">Ukuran</label>
                    <input type="text" id="ukuran" class="form-control" placeholder="Pilih alat dulu" readonly>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}"
                           class="form-control @error('jumlah') is-invalid @enderror" placeholder="Masukkan jumlah unit">
                    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_ambil">Tanggal & jam ambil</label>
                    <input type="datetime-local" id="tanggal_ambil" name="tanggal_ambil" value="{{ old('tanggal_ambil') }}"
                           class="form-control @error('tanggal_ambil') is-invalid @enderror">
                    @error('tanggal_ambil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_kembali">Tanggal kembali</label>
                    <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror">
                    @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="button" id="cekKetersediaan" class="btn btn-soft">Cek ketersediaan</button>
            <p id="hasilCek" class="check-result"></p>
        </section>

        <section class="card">
            <h2 class="card-title">2 Data pelanggan</h2>
            <p class="card-subtitle">Lengkapi kontak dan catatan booking.</p>

            <div class="form-group">
                <label for="nama_pelanggan">Nama pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                       class="form-control @error('nama_pelanggan') is-invalid @enderror" placeholder="Masukkan nama lengkap">
                @error('nama_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="telepon">Nomor telepon</label>
                <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}"
                       class="form-control @error('telepon') is-invalid @enderror" placeholder="0812xxxxxxx">
                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="catatan">Catatan</label>
                <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}"
                       class="form-control @error('catatan') is-invalid @enderror" placeholder="Contoh: pelanggan akan mengambil pagi hari">
                @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </section>
    </div>

    <aside class="card booking-summary">
        <h2 class="card-title">Ringkasan booking</h2>
        <p class="card-subtitle">Periksa kembali sebelum menyimpan.</p>

        <p class="summary-label">Alat dipilih</p>
        <p class="summary-value" id="ringkasAlat">—</p>

        <p class="summary-label">Durasi sewa</p>
        <p class="summary-value" id="ringkasDurasi">—</p>

        <p class="summary-label">Estimasi total</p>
        <p class="summary-total" id="ringkasTotal">—</p>

        <button type="submit" class="btn btn-primary">Simpan booking</button>

        <p class="summary-note">Booking aktif setelah data pelanggan dan minimal satu unit dipilih.</p>
        <p class="summary-note">Stok alat langsung dikunci saat booking disimpan.</p>
    </aside>
</form>
@endsection

@push('scripts')
<script>
    const dataAlat = @json($dataAlat);
    const pilihAlat = document.getElementById('alat_id');
    const inputJumlah = document.getElementById('jumlah');
    const inputAmbil = document.getElementById('tanggal_ambil');
    const inputKembali = document.getElementById('tanggal_kembali');
    const hasilCek = document.getElementById('hasilCek');

    function rupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungDurasi() {
        if (!inputAmbil.value || !inputKembali.value) {
            return null;
        }
        const ambil = new Date(inputAmbil.value.slice(0, 10));
        const kembali = new Date(inputKembali.value);
        const selisih = Math.round((kembali - ambil) / 86400000);
        return selisih < 0 ? null : Math.max(1, selisih);
    }

    function perbaruiRingkasan() {
        const alat = dataAlat[pilihAlat.value];
        const jumlah = parseInt(inputJumlah.value) || 0;
        const durasi = hitungDurasi();

        document.getElementById('ukuran').value = alat ? alat.ukuran : '';
        document.getElementById('ringkasAlat').textContent = alat ? `${alat.nama} · ${jumlah} unit` : '—';
        document.getElementById('ringkasDurasi').textContent = durasi ? `${durasi} hari` : '—';
        document.getElementById('ringkasTotal').textContent = alat && durasi && jumlah ? rupiah(alat.harga * jumlah * durasi) : '—';
        hasilCek.textContent = '';
        hasilCek.className = 'check-result';
    }

    function cekKetersediaan() {
        const alat = dataAlat[pilihAlat.value];
        const jumlah = parseInt(inputJumlah.value) || 0;

        if (!alat) {
            hasilCek.textContent = 'Pilih alat terlebih dahulu.';
            hasilCek.className = 'check-result gagal';
        } else if (jumlah > alat.stok) {
            hasilCek.textContent = `Stok tidak cukup. ${alat.nama} hanya tersisa ${alat.stok} unit.`;
            hasilCek.className = 'check-result gagal';
        } else if (!hitungDurasi()) {
            hasilCek.textContent = 'Lengkapi tanggal ambil dan tanggal kembali dengan benar.';
            hasilCek.className = 'check-result gagal';
        } else {
            hasilCek.textContent = `Unit tersedia. Sisa ${alat.stok - jumlah} unit setelah booking ini.`;
            hasilCek.className = 'check-result sukses';
        }
    }

    [pilihAlat, inputJumlah, inputAmbil, inputKembali].forEach((elemen) => {
        elemen.addEventListener('input', perbaruiRingkasan);
        elemen.addEventListener('change', perbaruiRingkasan);
    });
    document.getElementById('cekKetersediaan').addEventListener('click', cekKetersediaan);

    perbaruiRingkasan();
</script>
@endpush
