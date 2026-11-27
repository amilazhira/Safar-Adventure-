<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $jenis = in_array($request->query('jenis'), [Transaksi::PEMASUKAN, Transaksi::PENGELUARAN])
            ? $request->query('jenis')
            : null;

        $bulanIni = [now()->startOfMonth(), now()->endOfMonth()];
        $bulanLalu = [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()];

        $pemasukan = $this->jumlah(Transaksi::PEMASUKAN, $bulanIni);
        $pemasukanBulanLalu = $this->jumlah(Transaksi::PEMASUKAN, $bulanLalu);
        $pengeluaran = $this->jumlah(Transaksi::PENGELUARAN, $bulanIni);

        $transaksis = Transaksi::query()
            ->when($jenis, fn ($query) => $query->where('jenis', $jenis))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('keuangan.index', [
            'transaksis' => $transaksis,
            'jenis' => $jenis,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pemasukan - $pengeluaran,
            'perubahanPemasukan' => $pemasukanBulanLalu > 0
                ? round(($pemasukan - $pemasukanBulanLalu) / $pemasukanBulanLalu * 100, 1)
                : null,
            'persenPengeluaran' => $pemasukan > 0 ? round($pengeluaran / $pemasukan * 100, 1) : null,
        ]);
    }

    public function create()
    {
        return view('keuangan.form', ['transaksi' => new Transaksi(['jenis' => Transaksi::PENGELUARAN, 'tanggal' => now()])]);
    }

    public function store(Request $request)
    {
        $transaksi = Transaksi::create($this->validasi($request) + ['kode' => Transaksi::kodeBaru()]);
        AuditLog::catat('Keuangan', "Mencatat {$this->ringkas($transaksi)}");

        return redirect()->route('keuangan.index')->with('sukses', 'Transaksi berhasil dicatat.');
    }

    public function edit(Transaksi $transaksi)
    {
        if ($transaksi->otomatis()) {
            return redirect()->route('keuangan.index')
                ->with('gagal', 'Transaksi dari booking dicatat otomatis dan tidak bisa diubah.');
        }

        return view('keuangan.form', ['transaksi' => $transaksi]);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->otomatis()) {
            return redirect()->route('keuangan.index')
                ->with('gagal', 'Transaksi dari booking dicatat otomatis dan tidak bisa diubah.');
        }

        $transaksi->update($this->validasi($request));
        AuditLog::catat('Keuangan', "Mengubah {$this->ringkas($transaksi)}");

        return redirect()->route('keuangan.index')->with('sukses', 'Perubahan transaksi disimpan.');
    }

    public function destroy(Transaksi $transaksi)
    {
        if ($transaksi->otomatis()) {
            return redirect()->route('keuangan.index')
                ->with('gagal', 'Transaksi dari booking dicatat otomatis dan tidak bisa dihapus.');
        }

        $transaksi->delete();
        AuditLog::catat('Keuangan', "Menghapus {$this->ringkas($transaksi)}");

        return redirect()->route('keuangan.index')->with('sukses', "Transaksi {$transaksi->kode} dihapus.");
    }

    private function ringkas(Transaksi $transaksi): string
    {
        return strtolower($transaksi->jenis) . " {$transaksi->kode} · {$transaksi->keterangan} · Rp "
            . number_format($transaksi->nominal, 0, ',', '.');
    }

    private function jumlah(string $jenis, array $periode): int
    {
        return (int) Transaksi::where('jenis', $jenis)->whereBetween('tanggal', $periode)->sum('nominal');
    }

    private function validasi(Request $request): array
    {
        $kategoriValid = Transaksi::KATEGORI[$request->input('jenis')] ?? [];

        return $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', Rule::in([Transaksi::PEMASUKAN, Transaksi::PENGELUARAN])],
            'kategori' => ['required', Rule::in($kategoriValid)],
            'keterangan' => ['required', 'string', 'max:150'],
            'nominal' => ['required', 'integer', 'min:1'],
        ], [
            'required' => ':attribute wajib diisi.',
            'date' => ':attribute tidak valid.',
            'in' => ':attribute tidak sesuai dengan jenis transaksi.',
            'integer' => ':attribute harus berupa angka.',
            'nominal.min' => 'Nominal minimal Rp 1.',
            'max' => ':attribute maksimal :max karakter.',
        ], [
            'tanggal' => 'Tanggal',
            'jenis' => 'Jenis',
            'kategori' => 'Kategori',
            'keterangan' => 'Keterangan',
            'nominal' => 'Nominal',
        ]);
    }
}
