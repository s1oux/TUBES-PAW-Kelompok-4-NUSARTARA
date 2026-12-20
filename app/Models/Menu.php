<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'kategori_menu_id',
        'nama',
        'deskripsi',
        'harga',
        'foto',
        'stok_porsi',
        'tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok_porsi' => 'integer',
            'tersedia' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMenu::class, 'kategori_menu_id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(PesananDetail::class);
    }

    public function resep(): HasMany
    {
        return $this->hasMany(Resep::class);
    }

    /** Menu yang boleh dipesan: ditandai tersedia dan stok porsi > 0 */
    public function scopeBisaDipesan(Builder $query): Builder
    {
        return $query->where('tersedia', true)->where('stok_porsi', '>', 0);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}
