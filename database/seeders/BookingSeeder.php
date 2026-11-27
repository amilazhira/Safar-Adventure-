<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $senin = now()->startOfWeek();
        $hariIni = now()->startOfDay();
        $alat = Alat::pluck('id', 'kode');

        $bookings = [
            ['BKG-24050', 'Andi Saputra', '081298765432', 'TND-038-A', 1, $senin->copy()->subWeek()->setTime(9, 0), 2, 300000, Booking::SELESAI],
            ['BKG-24052', 'Maya Sari', '081377788899', 'CRR-045-A', 1, $senin->copy()->subWeek()->addDays(3)->setTime(10, 0), 2, 250000, Booking::SELESAI],
            ['BKG-24064', 'Fajar Nugraha', '0812345678', 'TND-038-A', 1, $senin->copy()->setTime(20, 0), 2, 200000, Booking::SELESAI],
            ['BKG-24068', 'Dian Ayu', '0896142578', 'CRR-045-A', 1, $senin->copy()->setTime(18, 0), 2, 125000, Booking::TERLAMBAT],
            ['BKG-24059', 'Siska Wulandari', '0812345678', 'SLP-001-F', 2, $senin->copy()->addDay()->setTime(15, 0), 1, 50000, Booking::SELESAI],
            ['BKG-24070', 'Tia Rahma', '081311122233', 'JKT-M-A', 1, $hariIni->copy()->subDay()->setTime(10, 0), 2, 60000, Booking::DIBOOKING],
            ['BKG-24071', 'Raka Pratama', '0812345678', 'TND-038-A', 1, $hariIni->copy()->setTime(8, 0), 3, 450000, Booking::DISEWA],
            ['BKG-24072', 'Nadia Putri', '081255566677', 'SPT-039-B', 1, $hariIni->copy()->setTime(15, 0), 2, 100000, Booking::DIBOOKING],
            ['BKG-24073', 'Rizky Maulana', '081244455566', 'KMP-010-A', 2, $hariIni->copy()->addDay()->setTime(9, 0), 2, 80000, Booking::DIBOOKING],
        ];

        foreach ($bookings as [$kode, $nama, $telepon, $kodeAlat, $jumlah, $ambil, $lamaHari, $total, $status]) {
            Booking::create([
                'kode' => $kode,
                'nama_pelanggan' => $nama,
                'telepon' => $telepon,
                'alat_id' => $alat[$kodeAlat],
                'jumlah' => $jumlah,
                'tanggal_ambil' => $ambil,
                'tanggal_kembali' => $ambil->copy()->addDays($lamaHari)->toDateString(),
                'total' => $total,
                'status' => $status,
            ]);
        }
    }
}
