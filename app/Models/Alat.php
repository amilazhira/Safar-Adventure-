<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'ukuran',
        'kondisi',
        'stok_tersedia',
        'stok_total',
        'harga_per_hari',
        'status',
    ];

    public const KATEGORI = ['Tenda', 'Carrier', 'Sepatu', 'Jaket', 'Sleeping Bag', 'Alat Masak', 'Lainnya'];
    public const KONDISI = ['Sangat Baik', 'Baik', 'Dicuci', 'Rusak ringan'];
    public const STATUS = ['Tersedia', 'Dicuci', 'Perbaikan'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function badgeClass(): string
    {
        return match ($this->status) {
            'Tersedia' => 'badge-success',
            'Perbaikan' => 'badge-warning',
            default => 'badge-muted',
        };
    }
}
