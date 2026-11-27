<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const PERAN = [
        'admin' => 'Pemilik/Admin',
        'petugas' => 'Petugas Toko',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function kodePengguna(): string
    {
        $awalan = $this->role === 'admin' ? 'ADM' : 'PTG';

        return $awalan . '-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    public function namaPeran(): string
    {
        return self::PERAN[$this->role] ?? $this->role;
    }
}
