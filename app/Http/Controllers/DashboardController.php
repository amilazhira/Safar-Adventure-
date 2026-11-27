<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Booking;

class DashboardController extends Controller
{
    private const STATUS_PENDAPATAN = [Booking::DISEWA, Booking::TERLAMBAT, Booking::SELESAI];

    public function index()
    {
        $awalMinggu = now()->startOfWeek();
        $akhirMinggu = now()->endOfWeek();

        $pendapatanMingguIni = $this->pendapatan($awalMinggu, $akhirMinggu);
        $pendapatanMingguLalu = $this->pendapatan($awalMinggu->copy()->subWeek(), $akhirMinggu->copy()->subWeek());
        $perubahanPendapatan = $pendapatanMingguLalu > 0
            ? round(($pendapatanMingguIni - $pendapatanMingguLalu) / $pendapatanMingguLalu * 100, 1)
            : 0;

        $bookingAktif = Booking::whereIn('status', [Booking::DIBOOKING, Booking::DISEWA])->count();
        $diambilHariIni = Booking::where('status', Booking::DIBOOKING)
            ->whereDate('tanggal_ambil', today())
            ->count();

        $unitDisewa = Booking::whereIn('status', [Booking::DISEWA, Booking::TERLAMBAT])->sum('jumlah');
        $totalUnit = Alat::sum('stok_total');

        $terlambat = Booking::where('status', Booking::TERLAMBAT)->count();

        $perluPerhatian = [
            [
                'judul' => Booking::where('status', Booking::DIBOOKING)->where('tanggal_ambil', '<', today())->count() . ' pengambilan terlambat',
                'keterangan' => 'Hubungi pelanggan hari ini',
            ],
            [
                'judul' => $diambilHariIni . ' pengambilan hari ini',
                'keterangan' => 'Unit sudah siap',
            ],
            [
                'judul' => Alat::where('status', 'Perbaikan')->count() . ' alat perlu diperbaiki',
                'keterangan' => 'Cek kondisi di Data Alat',
            ],
        ];

        $grafik = $this->grafikMingguan($awalMinggu);

        $bookingTerbaru = Booking::with('alat')
            ->orderByDesc('tanggal_ambil')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'pendapatanMingguIni',
            'perubahanPendapatan',
            'bookingAktif',
            'diambilHariIni',
            'unitDisewa',
            'totalUnit',
            'terlambat',
            'perluPerhatian',
            'grafik',
            'bookingTerbaru',
        ));
    }

    private function pendapatan($dari, $sampai): int
    {
        return (int) Booking::whereIn('status', self::STATUS_PENDAPATAN)
            ->whereBetween('tanggal_ambil', [$dari, $sampai])
            ->sum('total');
    }

    private function grafikMingguan($awalMinggu): array
    {
        $namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $label = [];
        $nilai = [];

        foreach ($namaHari as $i => $hari) {
            $tanggal = $awalMinggu->copy()->addDays($i);
            $label[] = $hari;
            $nilai[] = (int) Booking::whereIn('status', self::STATUS_PENDAPATAN)
                ->whereDate('tanggal_ambil', $tanggal)
                ->sum('total');
        }

        return ['label' => $label, 'nilai' => $nilai];
    }
}
