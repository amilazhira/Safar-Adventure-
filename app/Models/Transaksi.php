<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Transaksi extends Model
{
    public const PEMASUKAN = 'Pemasukan';
    public const PENGELUARAN = 'Pengeluaran';

    public const KATEGORI = [
        self::PEMASUKAN => ['Penyewaan', 'Denda', 'Pemasukan lain'],
        self::PENGELUARAN => ['Perawatan alat', 'Pembelian alat', 'Operasional', 'Gaji', 'Pengeluaran lain'],
    ];

    protected $fillable = [
        'kode',
        'tanggal',
        'jenis',
        'kategori',
        'keterangan',
        'nominal',
        'booking_id',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public static function kodeBaru(): string
    {
        $nomorTerakhir = (int) Str::after(static::max('kode') ?? 'TRX-25100', 'TRX-');

        return 'TRX-' . ($nomorTerakhir + 1);
    }

    public static function catatDariBooking(Booking $booking): void
    {
        static::create([
            'kode' => static::kodeBaru(),
            'tanggal' => now(),
            'jenis' => self::PEMASUKAN,
            'kategori' => 'Penyewaan',
            'keterangan' => "{$booking->kode} · {$booking->nama_pelanggan}",
            'nominal' => $booking->total,
            'booking_id' => $booking->id,
        ]);

        if ($booking->denda > 0) {
            static::create([
                'kode' => static::kodeBaru(),
                'tanggal' => now(),
                'jenis' => self::PEMASUKAN,
                'kategori' => 'Denda',
                'keterangan' => "Denda {$booking->kode} · {$booking->nama_pelanggan}",
                'nominal' => $booking->denda,
                'booking_id' => $booking->id,
            ]);
        }
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function otomatis(): bool
    {
        return $this->booking_id !== null;
    }
}
