<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\AuditLog;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingCepatController extends Controller
{
    public function create()
    {
        $alats = Alat::where('status', 'Tersedia')
            ->where('stok_tersedia', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('booking-cepat.create', [
            'alats' => $alats,
            'dataAlat' => $alats->mapWithKeys(fn ($alat) => [
                $alat->id => [
                    'nama' => $alat->nama,
                    'ukuran' => $alat->ukuran,
                    'harga' => $alat->harga_per_hari,
                    'stok' => $alat->stok_tersedia,
                ],
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alat_id' => ['required', 'exists:alats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_ambil' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute tidak ditemukan.',
            'integer' => ':attribute harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal 1 unit.',
            'date' => ':attribute tidak valid.',
            'tanggal_ambil.after_or_equal' => 'Tanggal ambil tidak boleh sebelum hari ini.',
            'telepon.regex' => 'Nomor telepon harus 8-15 digit angka.',
            'max' => ':attribute maksimal :max karakter.',
        ], [
            'alat_id' => 'Alat',
            'jumlah' => 'Jumlah',
            'tanggal_ambil' => 'Tanggal & jam ambil',
            'tanggal_kembali' => 'Tanggal kembali',
            'nama_pelanggan' => 'Nama pelanggan',
            'telepon' => 'Nomor telepon',
            'catatan' => 'Catatan',
        ]);

        $ambil = Carbon::parse($data['tanggal_ambil']);
        $kembali = Carbon::parse($data['tanggal_kembali']);

        if ($kembali->lt($ambil->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                'tanggal_kembali' => 'Tanggal kembali tidak boleh sebelum tanggal ambil.',
            ]);
        }

        $booking = DB::transaction(function () use ($data, $ambil, $kembali) {
            $alat = Alat::lockForUpdate()->findOrFail($data['alat_id']);

            if ($alat->status !== 'Tersedia' || $alat->stok_tersedia < $data['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$alat->nama} hanya tersisa {$alat->stok_tersedia} unit.",
                ]);
            }

            $alat->decrement('stok_tersedia', $data['jumlah']);

            return Booking::create([
                'kode' => $this->kodeBaru(),
                'nama_pelanggan' => $data['nama_pelanggan'],
                'telepon' => $data['telepon'],
                'alat_id' => $alat->id,
                'jumlah' => $data['jumlah'],
                'tanggal_ambil' => $ambil,
                'tanggal_kembali' => $kembali->toDateString(),
                'total' => $alat->harga_per_hari * $data['jumlah'] * $this->durasiHari($ambil, $kembali),
                'status' => Booking::DIBOOKING,
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        AuditLog::catat('Booking', "Membuat booking {$booking->kode} untuk {$booking->nama_pelanggan}");

        return redirect()->route('booking.show', $booking)
            ->with('sukses', "Booking {$booking->kode} untuk {$booking->nama_pelanggan} berhasil disimpan.");
    }

    private function durasiHari(Carbon $ambil, Carbon $kembali): int
    {
        return max(1, (int) $ambil->copy()->startOfDay()->diffInDays($kembali->copy()->startOfDay()));
    }

    private function kodeBaru(): string
    {
        $nomorTerakhir = (int) Str::after(Booking::max('kode') ?? 'BKG-0', 'BKG-');

        return 'BKG-' . ($nomorTerakhir + 1);
    }
}
