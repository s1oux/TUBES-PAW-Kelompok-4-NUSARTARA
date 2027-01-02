<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMenu extends Model
{
    protected $table = 'kategori_menu';

    protected $fillable = ['nama', 'deskripsi'];

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}
