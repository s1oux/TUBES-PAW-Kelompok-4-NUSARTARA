<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_PEMILIK = 'pemilik';
    public const ROLE_TIM_CATERING = 'tim_catering';
    public const ROLE_PELANGGAN = 'pelanggan';

    /**
     * 'role' sengaja TIDAK dimasukkan ke $fillable supaya tidak bisa
     * diubah lewat mass assignment dari form (misal saat register).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
        ];
    }

    public function pelanggan(): HasOne
    {
        return $this->hasOne(Pelanggan::class);
    }

    public function isPemilik(): bool
    {
        return $this->role === self::ROLE_PEMILIK;
    }

    public function isTimCatering(): bool
    {
        return $this->role === self::ROLE_TIM_CATERING;
    }

    public function isPelanggan(): bool
    {
        return $this->role === self::ROLE_PELANGGAN;
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_PEMILIK => 'Pemilik',
            self::ROLE_TIM_CATERING => 'Tim Catering',
            default => 'Pelanggan',
        };
    }
}
