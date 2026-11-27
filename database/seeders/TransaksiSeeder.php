<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $bookingSelesai = Booking::where('status', Booking::SELESAI)
            ->whereDoesntHave('transaksis')
            ->orderBy('tanggal_ambil')
            ->get();

        foreach ($bookingSelesai as $booking) {
            Transaksi::create([
                'kode' => Transaksi::kodeBaru(),
                'tanggal' => $booking->dikembalikan_pada ?? $booking->tanggal_kembali->copy()->setTime(10, 0),
                'jenis' => Transaksi::PEMASUKAN,
                'kategori' => 'Penyewaan',
                'keterangan' => "{$booking->kode} · {$booking->nama_pelanggan}",
                'nominal' => $booking->total,
                'booking_id' => $booking->id,
            ]);
        }

        if (Transaksi::whereNull('booking_id')->exists()) {
            return;
        }

        $bulanIni = now()->startOfMonth();
        $bulanLalu = now()->subMonthNoOverflow()->startOfMonth();

        $manual = [
            [$bulanLalu->copy()->addDays(27), Transaksi::PEMASUKAN, 'Penyewaan', 'Rekap penyewaan bulan lalu', 1200000],
            [$bulanLalu->copy()->addDays(12), Transaksi::PENGELUARAN, 'Perawatan alat', 'Servis resleting tenda', 150000],
            [$bulanIni->copy()->addDays(2), Transaksi::PENGELUARAN, 'Operasional', 'Listrik dan internet toko', 350000],
            [$bulanIni->copy()->addDays(9), Transaksi::PENGELUARAN, 'Perawatan alat', 'Laundry jaket dan sleeping bag', 120000],
            [$bulanIni->copy()->addDays(15), Transaksi::PENGELUARAN, 'Pembelian alat', 'Beli 2 kompor portable', 300000],
        ];

        foreach ($manual as [$tanggal, $jenis, $kategori, $keterangan, $nominal]) {
            Transaksi::create([
                'kode' => Transaksi::kodeBaru(),
                'tanggal' => $tanggal->setTime(10, 0),
                'jenis' => $jenis,
                'kategori' => $kategori,
                'keterangan' => $keterangan,
                'nominal' => $nominal,
            ]);
        }
    }
}
