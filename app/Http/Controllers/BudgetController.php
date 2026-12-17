<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Budget;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $this->bulanDariRequest($request);

        $anggaran = Budget::whereDate('bulan', $bulan)->pluck('nominal', 'kategori');

        $realisasi = Transaksi::where('jenis', Transaksi::PENGELUARAN)
            ->whereBetween('tanggal', [$bulan->copy()->startOfMonth(), $bulan->copy()->endOfMonth()])
            ->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $rincian = collect(Budget::daftarKategori())->map(function ($kategori) use ($anggaran, $realisasi) {
            $nominalAnggaran = (int) ($anggaran[$kategori] ?? 0);
            $nominalRealisasi = (int) ($realisasi[$kategori] ?? 0);

            return [
                'kategori' => $kategori,
                'anggaran' => $nominalAnggaran,
                'realisasi' => $nominalRealisasi,
                'persen' => $nominalAnggaran > 0 ? round($nominalRealisasi / $nominalAnggaran * 100) : null,
            ];
        });

        return view('budget.index', [
            'bulan' => $bulan,
            'rincian' => $rincian,
            'totalAnggaran' => $rincian->sum('anggaran'),
            'totalRealisasi' => $rincian->sum('realisasi'),
        ]);
    }

    public function simpan(Request $request)
    {
        $bulan = $this->bulanDariRequest($request);

        $data = $request->validate([
            'anggaran' => ['required', 'array'],
            'anggaran.*' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
        ], [
            'anggaran.*.integer' => 'Anggaran harus berupa angka.',
            'anggaran.*.min' => 'Anggaran tidak boleh minus.',
            'anggaran.*.max' => 'Anggaran maksimal Rp 4.294.967.295.',
        ]);

        foreach (Budget::daftarKategori() as $kategori) {
            $nominal = (int) ($data['anggaran'][$kategori] ?? 0);

            $anggaranTersimpan = Budget::whereDate('bulan', $bulan)->where('kategori', $kategori)->first();

            if ($nominal > 0) {
                $anggaranTersimpan
                    ? $anggaranTersimpan->update(['nominal' => $nominal])
                    : Budget::create(['bulan' => $bulan, 'kategori' => $kategori, 'nominal' => $nominal]);
            } else {
                $anggaranTersimpan?->delete();
            }
        }

        $total = array_sum(array_map('intval', $data['anggaran']));
        AuditLog::catat('Budget', 'Mengatur anggaran ' . $bulan->locale('id')->translatedFormat('F Y')
            . ' menjadi total Rp ' . number_format($total, 0, ',', '.'));

        return redirect()->route('budget.index', ['bulan' => $bulan->format('Y-m')])
            ->with('sukses', 'Anggaran ' . $bulan->locale('id')->translatedFormat('F Y') . ' berhasil disimpan.');
    }

    private function bulanDariRequest(Request $request): Carbon
    {
        $bulan = $request->input('bulan');

        if (is_string($bulan) && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            return Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfDay();
        }

        return now()->startOfMonth();
    }
}
