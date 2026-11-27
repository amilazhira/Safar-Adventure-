@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Ringkasan hari ini')
@section('subtitle', 'Selamat datang kembali. Berikut kondisi operasional Safar Adventure.')

@section('content')
<div class="stat-grid">
    <div class="stat-card stat-card-accent">
        <p class="stat-label">Pendapatan minggu ini</p>
        <p class="stat-value">Rp {{ number_format($pendapatanMingguIni, 0, ',', '.') }}</p>
        <p class="stat-note">{{ $perubahanPendapatan >= 0 ? '+' : '' }}{{ $perubahanPendapatan }}% dari minggu lalu</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Booking aktif</p>
        <p class="stat-value">{{ $bookingAktif }}</p>
        <p class="stat-note">{{ $diambilHariIni }} perlu diambil hari ini</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Alat sedang disewa</p>
        <p class="stat-value">{{ $unitDisewa }}</p>
        <p class="stat-note">dari {{ $totalUnit }} unit aktif</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Terlambat</p>
        <p class="stat-value">{{ $terlambat }}</p>
        <p class="stat-note">Perlu tindak lanjut</p>
    </div>
</div>

<div class="dashboard-row">
    <section class="card card-chart">
        <h2 class="card-title">Pendapatan mingguan</h2>
        <p class="card-subtitle">Total transaksi selesai per hari</p>
        <div class="chart-wrap">
            <canvas id="grafikPendapatan"></canvas>
        </div>
    </section>

    <section class="card card-attention">
        <h2 class="card-title">Perlu perhatian · {{ count($perluPerhatian) }}</h2>
        <p class="card-subtitle">Tindak lanjut operasional</p>
        <ul class="attention-list">
            @foreach ($perluPerhatian as $item)
                <li>
                    <p class="attention-title">{{ $item['judul'] }}</p>
                    <p class="attention-note">{{ $item['keterangan'] }}</p>
                </li>
            @endforeach
        </ul>
        <a href="{{ route('booking.index') }}" class="btn btn-soft btn-sm">Lihat semua aktivitas</a>
    </section>
</div>

<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Perlu perhatian</h2>
            <p class="card-subtitle">Tindak lanjut operasional</p>
        </div>
        <a href="{{ route('booking.index') }}" class="card-link">Lihat semua aktivitas</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Pelanggan</th>
                    <th>Alat</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookingTerbaru as $booking)
                    <tr>
                        <td data-label="Booking">{{ $booking->kode }}</td>
                        <td data-label="Pelanggan">{{ $booking->nama_pelanggan }}</td>
                        <td data-label="Alat">{{ $booking->alat->nama }} · {{ $booking->jumlah }}</td>
                        <td data-label="Jadwal">{{ $booking->tanggal_ambil->format('d/m/Y · H:i') }}</td>
                        <td data-label="Total">Rp {{ number_format($booking->total, 0, ',', '.') }}</td>
                        <td data-label="Status"><span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">Belum ada booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    const kanvas = document.getElementById('grafikPendapatan');
    const gradasi = kanvas.getContext('2d').createLinearGradient(0, 0, 0, 260);
    gradasi.addColorStop(0, 'rgba(198, 244, 50, 0.55)');
    gradasi.addColorStop(1, 'rgba(198, 244, 50, 0.05)');

    new Chart(kanvas, {
        type: 'line',
        data: {
            labels: @json($grafik['label']),
            datasets: [{
                data: @json($grafik['nilai']),
                borderColor: '#5B4FD6',
                borderWidth: 2,
                backgroundColor: gradasi,
                fill: true,
                cubicInterpolationMode: 'monotone',
                pointRadius: 0,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#5B4FD6',
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (konteks) => 'Rp ' + konteks.parsed.y.toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#8A8FA3', font: { family: 'Plus Jakarta Sans', size: 12 } },
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#EEEEF5' },
                    ticks: {
                        color: '#8A8FA3',
                        font: { family: 'Plus Jakarta Sans', size: 12 },
                        callback: (nilai) => nilai >= 1000000 ? (nilai / 1000000).toLocaleString('id-ID') + ' jt' : (nilai / 1000).toLocaleString('id-ID') + ' rb',
                    },
                },
            },
        },
    });
</script>
@endpush
