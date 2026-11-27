<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    private const STATUS_ANTREAN = [Booking::DISEWA, Booking::TERLAMBAT];

    public function index()
    {
        $bookings = Booking::with('alat')
            ->whereIn('status', self::STATUS_ANTREAN)
            ->orderBy('tanggal_kembali')
            ->get();

        return view('pengembalian.index', [
            'bookings' => $bookings,
            'jumlahTerlambat' => $bookings->where('status', Booking::TERLAMBAT)->count(),
        ]);
    }

    public function proses(Booking $booking)
    {
        if (! in_array($booking->status, self::STATUS_ANTREAN)) {
            return redirect()->route('pengembalian.index')
                ->with('gagal', "Booking {$booking->kode} tidak sedang disewa.");
        }

        $booking->load('alat');

        return view('pengembalian.proses', [
            'booking' => $booking,
            'hariTerlambat' => $booking->hariTerlambat(),
            'dendaOtomatis' => $booking->dendaOtomatis(),
        ]);
    }

    public function simpan(Request $request, Booking $booking)
    {
        if (! in_array($booking->status, self::STATUS_ANTREAN)) {
            return redirect()->route('pengembalian.index')
                ->with('gagal', "Booking {$booking->kode} sudah diproses sebelumnya.");
        }

        $data = $request->validate([
            'kondisi_kembali' => ['required', Rule::in(Booking::KONDISI_KEMBALI)],
            'denda' => ['required', 'integer', 'min:0'],
            'sudah_diperiksa' => ['accepted'],
        ], [
            'kondisi_kembali.required' => 'Kondisi alat wajib dipilih.',
            'kondisi_kembali.in' => 'Kondisi alat tidak valid.',
            'denda.required' => 'Denda wajib diisi, isi 0 jika tidak ada.',
            'denda.integer' => 'Denda harus berupa angka.',
            'denda.min' => 'Denda tidak boleh minus.',
            'sudah_diperiksa.accepted' => 'Centang dulu bahwa semua unit sudah diperiksa.',
        ]);

        DB::transaction(function () use ($booking, $data) {
            $booking->update([
                'status' => Booking::SELESAI,
                'dikembalikan_pada' => now(),
                'kondisi_kembali' => $data['kondisi_kembali'],
                'denda' => $data['denda'],
            ]);

            Transaksi::catatDariBooking($booking);

            if ($data['kondisi_kembali'] === 'Hilang') {
                $booking->alat()->decrement('stok_total', $booking->jumlah);
            } else {
                $booking->alat()->increment('stok_tersedia', $booking->jumlah);
            }
        });

        AuditLog::catat('Pengembalian', "Menyelesaikan pengembalian {$booking->kode} (kondisi {$booking->kondisi_kembali}, denda Rp " . number_format($booking->denda, 0, ',', '.') . ')');

        return redirect()->route('pengembalian.index')
            ->with('sukses', "Pengembalian {$booking->kode} selesai diproses.");
    }
}
