<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');
        $kategori = $request->query('kategori');

        $alats = Alat::query()
            ->when($cari, fn ($query) => $query->where(function ($query) use ($cari) {
                $query->where('kode', 'like', "%{$cari}%")
                    ->orWhere('nama', 'like', "%{$cari}%");
            }))
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('kode')
            ->get();

        return view('alat.index', [
            'alats' => $alats,
            'totalData' => Alat::count(),
            'daftarKategori' => Alat::KATEGORI,
            'cari' => $cari,
            'kategori' => $kategori,
        ]);
    }

    public function create()
    {
        return view('alat.form', ['alat' => new Alat()]);
    }

    public function store(Request $request)
    {
        $alat = Alat::create($this->validasi($request));
        AuditLog::catat('Data Alat', "Menambahkan alat {$alat->kode} · {$alat->nama}");

        return redirect()->route('alat.index')->with('sukses', 'Alat berhasil ditambahkan.');
    }

    public function edit(Alat $alat)
    {
        return view('alat.form', ['alat' => $alat]);
    }

    public function update(Request $request, Alat $alat)
    {
        $alat->update($this->validasi($request, $alat));
        AuditLog::catat('Data Alat', "Mengubah data alat {$alat->kode} (stok {$alat->stok_tersedia}/{$alat->stok_total}, status {$alat->status})");

        return redirect()->route('alat.index')->with('sukses', 'Perubahan berhasil disimpan.');
    }

    public function destroy(Alat $alat)
    {
        if ($alat->bookings()->exists()) {
            return back()->with('gagal', 'Alat tidak bisa dihapus karena sudah punya riwayat booking.');
        }

        $alat->delete();
        AuditLog::catat('Data Alat', "Menghapus alat {$alat->kode} · {$alat->nama}");

        return redirect()->route('alat.index')->with('sukses', 'Alat berhasil dihapus.');
    }

    private function validasi(Request $request, ?Alat $alat = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('alats', 'kode')->ignore($alat)],
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(Alat::KATEGORI)],
            'ukuran' => ['nullable', 'string', 'max:50'],
            'kondisi' => ['required', Rule::in(Alat::KONDISI)],
            'stok_total' => ['required', 'integer', 'min:0'],
            'stok_tersedia' => ['required', 'integer', 'min:0', 'lte:stok_total'],
            'harga_per_hari' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(Alat::STATUS)],
        ], [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai alat lain.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => ':attribute tidak valid.',
            'stok_tersedia.lte' => 'Stok tersedia tidak boleh melebihi stok total.',
        ], [
            'kode' => 'Kode barang',
            'nama' => 'Nama barang',
            'kategori' => 'Kategori',
            'ukuran' => 'Ukuran',
            'kondisi' => 'Kondisi',
            'stok_total' => 'Stok total',
            'stok_tersedia' => 'Stok tersedia',
            'harga_per_hari' => 'Harga per hari',
            'status' => 'Status',
        ]);
    }
}
