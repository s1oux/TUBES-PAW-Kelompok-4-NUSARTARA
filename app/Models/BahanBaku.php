<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $fillable = ['nama', 'satuan', 'stok', 'stok_minimum'];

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

    /** Bahan yang stoknya sudah di bawah atau sama dengan batas minimum */
    public function scopeMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}
