<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = KategoriMenu::pluck('id', 'nama');

        $data = [
            ['Nasi Box', 'Nasi Box Ayam Bakar', 'Nasi, ayam bakar, lalapan, sambal, kerupuk', 25000, 200],
            ['Nasi Box', 'Nasi Box Rendang', 'Nasi, rendang sapi, sayur, sambal', 32000, 150],
            ['Nasi Box', 'Nasi Box Ikan Goreng', 'Nasi, ikan goreng, tumis kangkung, sambal', 27000, 150],
            ['Prasmanan', 'Paket Prasmanan Standar', 'Nasi, 2 lauk, 1 sayur, kerupuk, buah (per porsi)', 45000, 300],
            ['Prasmanan', 'Paket Prasmanan Premium', 'Nasi, 3 lauk, 2 sayur, sup, kerupuk, buah (per porsi)', 65000, 200],
            ['Snack Box', 'Snack Box A', 'Risoles, lemper, kue lapis, air mineral', 15000, 250],
            ['Snack Box', 'Snack Box B', 'Pastel, donat, puding, air mineral', 18000, 250],
            ['Tumpeng', 'Tumpeng Mini (10 porsi)', 'Tumpeng nasi kuning lengkap dengan lauk pauk', 350000, 30],
        ];

        foreach ($data as [$kat, $nama, $deskripsi, $harga, $stok]) {
            Menu::create([
                'kategori_menu_id' => $kategori[$kat],
                'nama' => $nama,
                'deskripsi' => $deskripsi,
                'harga' => $harga,
                'stok_porsi' => $stok,
                'tersedia' => true,
            ]);
        }
    }
}
