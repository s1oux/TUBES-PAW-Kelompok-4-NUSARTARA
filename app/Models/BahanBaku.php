<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    public const TIPE_PRIMER = 'primer';
    public const TIPE_SEKUNDER = 'sekunder';

    public const TIPE = [
        self::TIPE_PRIMER => 'Primer',
        self::TIPE_SEKUNDER => 'Sekunder',
    ];

    protected $fillable = ['nama', 'satuan', 'tipe', 'stok', 'stok_minimum'];

    protected function casts(): array
    {
        return [
            'stok' => 'decimal:2',
            'stok_minimum' => 'decimal:2',
        ];
    }

    public function resep(): HasMany
    {
        return $this->hasMany(Resep::class, 'bahan_baku_id');
    }

    public function isPrimer(): bool
    {
        return ($this->tipe ?? self::TIPE_PRIMER) === self::TIPE_PRIMER;
    }

    public function isSekunder(): bool
    {
        return $this->tipe === self::TIPE_SEKUNDER;
    }

    public function getTipeLabelAttribute(): string
    {
        return self::TIPE[$this->tipe] ?? 'Primer';
    }

    public function scopePrimer(Builder $query): Builder
    {
        return $query->where('tipe', self::TIPE_PRIMER);
    }

    public function scopeSekunder(Builder $query): Builder
    {
        return $query->where('tipe', self::TIPE_SEKUNDER);
    }

    /** Bahan yang stoknya sudah di bawah atau sama dengan batas minimum */
    public function scopeMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}
