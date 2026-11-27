<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    public const MODUL = [
        'Autentikasi',
        'Booking',
        'Pengambilan',
        'Pengembalian',
        'Data Alat',
        'Keuangan',
        'Budget',
        'Feedback',
        'Akun Pengguna',
    ];

    protected $fillable = [
        'user_id',
        'nama_pengguna',
        'modul',
        'aktivitas',
    ];

    public static function catat(string $modul, string $aktivitas, ?User $pengguna = null): void
    {
        $pengguna ??= auth()->user();

        static::create([
            'user_id' => $pengguna?->id,
            'nama_pengguna' => $pengguna?->name ?? 'Sistem',
            'modul' => $modul,
            'aktivitas' => $aktivitas,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
