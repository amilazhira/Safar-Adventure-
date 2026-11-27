<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = [
        'bulan',
        'kategori',
        'nominal',
    ];

    protected $casts = [
        'bulan' => 'date',
    ];

    public static function daftarKategori(): array
    {
        return Transaksi::KATEGORI[Transaksi::PENGELUARAN];
    }
}
