<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['baru', 'dibalas']) ? $request->query('tab') : 'semua';

        $feedbacks = Feedback::with('booking')
            ->when($tab === 'baru', fn ($query) => $query->whereNull('balasan'))
            ->when($tab === 'dibalas', fn ($query) => $query->whereNotNull('balasan'))
            ->latest()
            ->get();

        return view('feedback.index', [
            'feedbacks' => $feedbacks,
            'tab' => $tab,
            'jumlahBaru' => Feedback::whereNull('balasan')->count(),
        ]);
    }

    public function create()
    {
        return view('feedback.create', [
            'bookings' => Booking::orderByDesc('tanggal_ambil')->take(50)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'nama_pelanggan' => ['required_without:booking_id', 'nullable', 'string', 'max:100'],
            'isi' => ['required', 'string', 'max:1000'],
        ], [
            'booking_id.exists' => 'Booking tidak ditemukan.',
            'nama_pelanggan.required_without' => 'Isi nama pelanggan atau pilih booking-nya.',
            'isi.required' => 'Isi feedback wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
        ], [
            'nama_pelanggan' => 'Nama pelanggan',
            'isi' => 'Isi feedback',
        ]);

        if ($data['booking_id'] ?? null) {
            $data['nama_pelanggan'] = Booking::find($data['booking_id'])->nama_pelanggan;
        }

        Feedback::create($data);
        AuditLog::catat('Feedback', "Mencatat feedback dari {$data['nama_pelanggan']}");

        return redirect()->route('feedback.index')->with('sukses', 'Feedback berhasil dicatat.');
    }

    public function balas(Feedback $feedback)
    {
        $feedback->load('booking.alat');

        return view('feedback.balas', ['feedback' => $feedback]);
    }

    public function simpanBalasan(Request $request, Feedback $feedback)
    {
        $data = $request->validate([
            'balasan' => ['required', 'string', 'max:1000'],
        ], [
            'balasan.required' => 'Tulis balasan terlebih dahulu.',
            'balasan.max' => 'Balasan maksimal 1000 karakter.',
        ]);

        $feedback->update([
            'balasan' => $data['balasan'],
            'dibalas_pada' => now(),
        ]);
        AuditLog::catat('Feedback', "Membalas feedback dari {$feedback->nama_pelanggan}");

        return redirect()->route('feedback.index')
            ->with('sukses', "Balasan untuk {$feedback->nama_pelanggan} tersimpan.");
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        AuditLog::catat('Feedback', "Menghapus feedback dari {$feedback->nama_pelanggan}");

        return redirect()->route('feedback.index')->with('sukses', 'Feedback dihapus.');
    }
}
