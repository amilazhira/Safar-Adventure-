@extends('layouts.app')

@section('title', 'Feedback')
@section('breadcrumb', 'Safar / Pemilik & Admin')
@section('subtitle', 'Dengarkan pengalaman pelanggan dan tindak lanjuti masukannya.')

@section('content')
<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Masukan pelanggan</h2>
            <p class="card-subtitle">{{ $jumlahBaru }} masukan baru untuk ditindaklanjuti.</p>
        </div>
        <a href="{{ route('feedback.create') }}" class="btn btn-primary btn-sm btn-auto">Catat Feedback</a>
    </div>

    <nav class="tabs tabs-3">
        <a href="{{ route('feedback.index') }}" class="tab {{ $tab === 'semua' ? 'active' : '' }}">Semua</a>
        <a href="{{ route('feedback.index', ['tab' => 'baru']) }}" class="tab {{ $tab === 'baru' ? 'active' : '' }}">Baru</a>
        <a href="{{ route('feedback.index', ['tab' => 'dibalas']) }}" class="tab {{ $tab === 'dibalas' ? 'active' : '' }}">Dibalas</a>
    </nav>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Feedback</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($feedbacks as $feedback)
                    <tr>
                        <td data-label="Pelanggan">
                            <div>
                                <p class="cell-title">{{ $feedback->nama_pelanggan }}</p>
                                @if ($feedback->booking)
                                    <a href="{{ route('booking.show', $feedback->booking) }}" class="cell-note cell-link">{{ $feedback->booking->kode }}</a>
                                @endif
                            </div>
                        </td>
                        <td data-label="Feedback">
                            <div>
                                <p class="cell-title">{{ $feedback->isi }}</p>
                                @if ($feedback->sudahDibalas())
                                    <p class="cell-note">Balasan: {{ $feedback->balasan }}</p>
                                @endif
                            </div>
                        </td>
                        <td data-label="Tanggal">{{ $feedback->created_at->format('d/m/Y') }}</td>
                        <td data-label="Status">
                            <span class="badge {{ $feedback->sudahDibalas() ? 'badge-success' : 'badge-info' }}">{{ $feedback->status() }}</span>
                        </td>
                        <td data-label="Tindakan">
                            <a href="{{ route('feedback.balas', $feedback) }}" class="btn btn-soft btn-sm btn-action">
                                {{ $feedback->sudahDibalas() ? 'Lihat' : 'Balas' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">Belum ada feedback.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-info">Menampilkan {{ $feedbacks->count() }} data</p>
</section>
@endsection
