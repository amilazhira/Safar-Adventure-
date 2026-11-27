<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Booking;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private const JENIS = ['penyewaan', 'keuangan', 'kondisi-alat', 'pelanggan'];

    public function index(Request $request)
    {
        $bulan = $this->bulanDariRequest($request);
        $periode = $this->periode($bulan);

        $bookingPeriode = Booking::whereBetween('tanggal_ambil', $periode);

        return view('laporan.index', [
            'bulan' => $bulan,
            'pilihanBulan' => collect(range(0, 11))->map(fn ($i) => now()->startOfMonth()->subMonthsNoOverflow($i)),
            'ringkasan' => [
                'penyewaan' => (clone $bookingPeriode)->count() . ' booking di periode ini',
                'keuangan' => Transaksi::whereBetween('tanggal', $periode)->count() . ' transaksi di periode ini',
                'kondisi-alat' => Alat::count() . ' jenis alat, ' . Alat::where('status', '!=', 'Tersedia')->count() . ' sedang tidak tersedia',
                'pelanggan' => (clone $bookingPeriode)->get()->unique(fn ($booking) => $booking->nama_pelanggan . '|' . $booking->telepon)->count() . ' pelanggan di periode ini',
            ],
        ]);
    }

    public function unduh(Request $request, string $jenis): StreamedResponse
    {
        abort_unless(in_array($jenis, self::JENIS), 404);

        $bulan = $this->bulanDariRequest($request);
        $periode = $this->periode($bulan);

        [$judul, $baris] = match ($jenis) {
            'penyewaan' => $this->laporanPenyewaan($periode),
            'keuangan' => $this->laporanKeuangan($periode),
            'kondisi-alat' => $this->laporanKondisiAlat($periode),
            'pelanggan' => $this->laporanPelanggan($periode),
        };

        $namaFile = "laporan-{$jenis}-{$bulan->format('Y-m')}.csv";

        return response()->streamDownload(function () use ($judul, $baris, $bulan) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [$judul . ' - ' . $bulan->locale('id')->translatedFormat('F Y')], ';');
            fputcsv($file, [], ';');

            foreach ($baris as $isi) {
                fputcsv($file, $isi, ';');
            }

            fclose($file);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function laporanPenyewaan(array $periode): array
    {
        $baris = [['Kode', 'Pelanggan', 'Telepon', 'Alat', 'Jumlah', 'Diambil', 'Kembali', 'Total Sewa', 'Denda', 'Status']];

        $bookings = Booking::with('alat')->whereBetween('tanggal_ambil', $periode)->orderBy('tanggal_ambil')->get();

        foreach ($bookings as $booking) {
            $baris[] = [
                $booking->kode,
                $booking->nama_pelanggan,
                $this->teksExcel($booking->telepon),
                $booking->alat->nama,
                $booking->jumlah,
                $booking->tanggal_ambil->format('d/m/Y H:i'),
                $booking->tanggal_kembali->format('d/m/Y'),
                $booking->total,
                $booking->denda,
                $booking->status,
            ];
        }

        $baris[] = [];
        $baris[] = ['Jumlah booking', $bookings->count()];
        $baris[] = ['Total sewa', $bookings->sum('total')];
        $baris[] = ['Total denda', $bookings->sum('denda')];

        return ['Laporan Penyewaan', $baris];
    }

    private function laporanKeuangan(array $periode): array
    {
        $baris = [['Kode', 'Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Nominal']];

        $transaksis = Transaksi::whereBetween('tanggal', $periode)->orderBy('tanggal')->get();

        foreach ($transaksis as $transaksi) {
            $baris[] = [
                $transaksi->kode,
                $transaksi->tanggal->format('d/m/Y H:i'),
                $transaksi->jenis,
                $transaksi->kategori,
                $transaksi->keterangan,
                $transaksi->nominal,
            ];
        }

        $pemasukan = $transaksis->where('jenis', Transaksi::PEMASUKAN)->sum('nominal');
        $pengeluaran = $transaksis->where('jenis', Transaksi::PENGELUARAN)->sum('nominal');

        $baris[] = [];
        $baris[] = ['Total pemasukan', $pemasukan];
        $baris[] = ['Total pengeluaran', $pengeluaran];
        $baris[] = ['Saldo bersih', $pemasukan - $pengeluaran];

        return ['Laporan Keuangan', $baris];
    }

    private function laporanKondisiAlat(array $periode): array
    {
        $baris = [['Kode', 'Nama', 'Kategori', 'Ukuran', 'Kondisi', 'Status', 'Stok Tersedia', 'Stok Total', 'Harga/Hari', 'Disewa di Periode Ini']];

        $alats = Alat::withSum(['bookings as disewa' => fn ($query) => $query->whereBetween('tanggal_ambil', $periode)], 'jumlah')
            ->orderBy('kode')
            ->get();

        foreach ($alats as $alat) {
            $baris[] = [
                $alat->kode,
                $alat->nama,
                $alat->kategori,
                $alat->ukuran,
                $alat->kondisi,
                $alat->status,
                $alat->stok_tersedia,
                $alat->stok_total,
                $alat->harga_per_hari,
                (int) $alat->disewa,
            ];
        }

        $baris[] = [];
        $baris[] = ['Dicetak', now()->format('d/m/Y H:i')];

        return ['Laporan Kondisi Alat', $baris];
    }

    private function laporanPelanggan(array $periode): array
    {
        $baris = [['Nama', 'Telepon', 'Jumlah Booking', 'Total Transaksi', 'Booking Terakhir']];

        $pelanggan = Booking::whereBetween('tanggal_ambil', $periode)
            ->get()
            ->groupBy(fn ($booking) => $booking->nama_pelanggan . '|' . $booking->telepon)
            ->map(fn ($bookings) => [
                $bookings->first()->nama_pelanggan,
                $this->teksExcel($bookings->first()->telepon),
                $bookings->count(),
                $bookings->sum('total') + $bookings->sum('denda'),
                $bookings->max('tanggal_ambil')->format('d/m/Y'),
            ])
            ->sortByDesc(fn ($isi) => $isi[3]);

        foreach ($pelanggan as $isi) {
            $baris[] = $isi;
        }

        $baris[] = [];
        $baris[] = ['Jumlah pelanggan', $pelanggan->count()];

        return ['Laporan Pelanggan', $baris];
    }

    private function teksExcel(string $nilai): string
    {
        return '="' . $nilai . '"';
    }

    private function periode(Carbon $bulan): array
    {
        return [$bulan->copy()->startOfMonth(), $bulan->copy()->endOfMonth()];
    }

    private function bulanDariRequest(Request $request): Carbon
    {
        $bulan = $request->query('bulan');

        if (is_string($bulan) && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            return Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfDay();
        }

        return now()->startOfMonth();
    }
}
