@extends('layouts.app')

@section('title', 'Budget')
@section('breadcrumb', 'Safar / Pemilik & Admin')
@section('subtitle', 'Rencanakan dan awasi penggunaan anggaran toko.')

@php
    $namaBulan = $bulan->locale('id')->translatedFormat('F Y');
    $warna = ['#5B4FD6', '#C6F432', '#B8B6C9', '#8E86E8', '#3F4A12'];
@endphp

@section('content')
<div class="month-nav">
    <a href="{{ route('budget.index', ['bulan' => $bulan->copy()->subMonth()->format('Y-m')]) }}" class="btn btn-soft btn-sm btn-auto">‹ Sebelumnya</a>
    <span class="month-label">{{ $namaBulan }}</span>
    <a href="{{ route('budget.index', ['bulan' => $bulan->copy()->addMonth()->format('Y-m')]) }}" class="btn btn-soft btn-sm btn-auto">Berikutnya ›</a>
</div>

<div class="budget-row">
    <section class="card">
        <h2 class="card-title">Alokasi Anggaran {{ $bulan->locale('id')->translatedFormat('F') }}</h2>
        <p class="card-subtitle">Total anggaran Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</p>

        @if ($totalAnggaran > 0)
            <div class="donut-wrap">
                <canvas id="grafikAlokasi"></canvas>
            </div>
            <ul class="legend">
                @foreach ($rincian->where('anggaran', '>', 0)->values() as $i => $item)
                    <li>
                        <span class="legend-dot" style="background: {{ $warna[$i % count($warna)] }}"></span>
                        <span>{{ $item['kategori'] }}</span>
                        <span class="legend-value">Rp {{ number_format($item['anggaran'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="table-empty">Belum ada anggaran untuk bulan ini. Isi di form di bawah.</p>
        @endif
    </section>

    <section class="card">
        <h2 class="card-title">Penggunaan anggaran</h2>
        <p class="card-subtitle">
            Realisasi berdasarkan kategori · terpakai Rp {{ number_format($totalRealisasi, 0, ',', '.') }}
            dari Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
        </p>

        @foreach ($rincian as $item)
            <div class="usage-item">
                <div class="usage-head">
                    <span>{{ $item['kategori'] }}</span>
                    <span class="{{ ($item['persen'] ?? 0) > 100 ? 'text-danger' : '' }}">
                        {{ $item['persen'] === null ? ($item['realisasi'] > 0 ? 'Tanpa anggaran' : '-') : $item['persen'] . '%' }}
                    </span>
                </div>
                <div class="progress">
                    <div class="progress-bar {{ ($item['persen'] ?? 0) > 100 || ($item['persen'] === null && $item['realisasi'] > 0) ? 'over' : '' }}"
                         style="width: {{ $item['persen'] === null ? ($item['realisasi'] > 0 ? 100 : 0) : min($item['persen'], 100) }}%"></div>
                </div>
                <p class="usage-note">
                    Rp {{ number_format($item['realisasi'], 0, ',', '.') }} dari Rp {{ number_format($item['anggaran'], 0, ',', '.') }}
                </p>
            </div>
        @endforeach
    </section>
</div>

<section class="card card-form">
    <h2 class="card-title">Atur anggaran {{ $namaBulan }}</h2>
    <p class="card-subtitle">Kosongkan atau isi 0 untuk kategori yang tidak dianggarkan.</p>

    <form method="POST" action="{{ route('budget.simpan') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="bulan" value="{{ $bulan->format('Y-m') }}">

        <div class="form-grid">
            @foreach ($rincian as $item)
                <div class="form-group">
                    <label for="anggaran-{{ $loop->index }}">{{ $item['kategori'] }} (Rp)</label>
                    <input type="number" id="anggaran-{{ $loop->index }}" name="anggaran[{{ $item['kategori'] }}]" min="0" step="1000"
                           value="{{ old('anggaran.' . $item['kategori'], $item['anggaran'] ?: '') }}"
                           class="form-control @error('anggaran.' . $item['kategori']) is-invalid @enderror" placeholder="0">
                    @error('anggaran.' . $item['kategori']) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-auto">Simpan anggaran</button>
        </div>
    </form>
</section>
@endsection

@if ($totalAnggaran > 0)
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        const alokasi = @json($rincian->where('anggaran', '>', 0)->values());
        const warna = @json($warna);

        new Chart(document.getElementById('grafikAlokasi'), {
            type: 'doughnut',
            data: {
                labels: alokasi.map((item) => item.kategori),
                datasets: [{
                    data: alokasi.map((item) => item.anggaran),
                    backgroundColor: alokasi.map((item, i) => warna[i % warna.length]),
                    borderWidth: 4,
                    borderColor: '#FFFFFF',
                }],
            },
            options: {
                cutout: '68%',
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (konteks) => konteks.label + ': Rp ' + konteks.parsed.toLocaleString('id-ID'),
                        },
                    },
                },
            },
        });
    </script>
    @endpush
@endif
