<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class KategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Nasi Box', 'deskripsi' => 'Paket nasi kotak siap antar'],
            ['nama' => 'Prasmanan', 'deskripsi' => 'Paket prasmanan untuk acara besar'],
            ['nama' => 'Snack Box', 'deskripsi' => 'Kue dan camilan dalam kotak'],
            ['nama' => 'Tumpeng', 'deskripsi' => 'Tumpeng untuk syukuran dan perayaan'],
        ];

        foreach ($data as $item) {
            KategoriMenu::create($item);
        }
    }
}
