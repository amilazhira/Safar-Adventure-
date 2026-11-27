<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'booking_id',
        'nama_pelanggan',
        'isi',
        'balasan',
        'dibalas_pada',
    ];

    protected $casts = [
        'dibalas_pada' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function sudahDibalas(): bool
    {
        return $this->balasan !== null;
    }

    public function status(): string
    {
        return $this->sudahDibalas() ? 'Dibalas' : 'Baru';
    }
}
