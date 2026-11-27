<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;

class PengambilanController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('alat')
            ->where('status', Booking::DIBOOKING)
            ->orderBy('tanggal_ambil')
            ->get();

        return view('pengambilan.index', [
            'bookings' => $bookings,
            'jumlahHariIni' => $bookings->filter(fn ($booking) => $booking->tanggal_ambil->isToday())->count(),
            'jumlahTerlambat' => $bookings->filter(fn ($booking) => $booking->tanggal_ambil->lt(today()))->count(),
        ]);
    }

    public function konfirmasi(Booking $booking)
    {
        if ($booking->status !== Booking::DIBOOKING) {
            return back()->with('gagal', "Booking {$booking->kode} sudah tidak menunggu pengambilan.");
        }

        $booking->update(['status' => Booking::DISEWA]);
        AuditLog::catat('Pengambilan', "Mengubah status {$booking->kode} menjadi Sedang disewa");

        return redirect()->route('pengambilan.index')
            ->with('sukses', "Pengambilan {$booking->kode} dikonfirmasi. Status berubah menjadi Sedang disewa.");
    }
}
