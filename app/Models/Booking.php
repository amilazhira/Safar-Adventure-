<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const DIBOOKING = 'Dibooking';
    public const DISEWA = 'Sedang disewa';
    public const TERLAMBAT = 'Terlambat';
    public const SELESAI = 'Selesai';

    public const KONDISI_KEMBALI = ['Baik', 'Perlu dicuci', 'Rusak ringan', 'Rusak berat', 'Hilang'];

    protected $fillable = [
        'kode',
        'nama_pelanggan',
        'telepon',
        'alat_id',
        'jumlah',
        'tanggal_ambil',
        'tanggal_kembali',
        'total',
        'status',
        'dikembalikan_pada',
        'kondisi_kembali',
        'denda',
        'catatan',
    ];

    protected $casts = [
        'tanggal_ambil' => 'datetime',
        'tanggal_kembali' => 'date',
        'dikembalikan_pada' => 'datetime',
    ];

    public static function tandaiYangTerlambat(): void
    {
        static::where('status', self::DISEWA)
            ->whereDate('tanggal_kembali', '<', today())
            ->update(['status' => self::TERLAMBAT]);
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function hariTerlambat(): int
    {
        if (today()->lte($this->tanggal_kembali)) {
            return 0;
        }

        return (int) $this->tanggal_kembali->diffInDays(today());
    }

    public function dendaOtomatis(): int
    {
        return $this->hariTerlambat() * $this->alat->harga_per_hari * $this->jumlah;
    }

    public function badgeClass(): string
    {
        return match ($this->status) {
            self::DISEWA => 'badge-success',
            self::TERLAMBAT => 'badge-warning',
            self::DIBOOKING => 'badge-info',
            default => 'badge-muted',
        };
    }
}
