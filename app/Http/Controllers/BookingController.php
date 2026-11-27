<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private const TAB = [
        'semua' => null,
        'aktif' => [Booking::DIBOOKING, Booking::DISEWA],
        'terlambat' => [Booking::TERLAMBAT],
        'selesai' => [Booking::SELESAI],
    ];

    public function index(Request $request)
    {
        $tab = array_key_exists($request->query('tab'), self::TAB) ? $request->query('tab') : 'semua';
        $cari = $request->query('cari');
        $status = $request->query('status');

        $bookings = Booking::with('alat')
            ->when(self::TAB[$tab], fn ($query, $daftarStatus) => $query->whereIn('status', $daftarStatus))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($cari, fn ($query) => $query->where(function ($query) use ($cari) {
                $query->where('kode', 'like', "%{$cari}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$cari}%");
            }))
            ->orderByDesc('tanggal_ambil')
            ->get();

        return view('booking.index', [
            'bookings' => $bookings,
            'totalData' => Booking::count(),
            'daftarTab' => array_keys(self::TAB),
            'daftarStatus' => [Booking::DIBOOKING, Booking::DISEWA, Booking::TERLAMBAT, Booking::SELESAI],
            'tab' => $tab,
            'cari' => $cari,
            'status' => $status,
        ]);
    }

    public function show(Booking $booking)
    {
        $booking->load('alat');

        return view('booking.show', [
            'booking' => $booking,
            'durasi' => max(1, (int) $booking->tanggal_ambil->copy()->startOfDay()->diffInDays($booking->tanggal_kembali)),
        ]);
    }

    public function destroy(Booking $booking)
    {
        if ($booking->status !== Booking::DIBOOKING) {
            return back()->with('gagal', 'Hanya booking yang belum diambil yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            $booking->alat()->increment('stok_tersedia', $booking->jumlah);
            $booking->delete();
        });

        AuditLog::catat('Booking', "Membatalkan booking {$booking->kode} milik {$booking->nama_pelanggan}");

        return redirect()->route('booking.index')
            ->with('sukses', "Booking {$booking->kode} dibatalkan dan stok alat dikembalikan.");
    }
}
