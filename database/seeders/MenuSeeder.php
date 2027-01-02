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
            ['Nasi Box', 'Nasi Bakar Bali Sambal Matah', 'Nasi Bakar Bali, Ayam Suwir Sambal Matah, Sate Lilit, Tumis Kacang Panjang, Tempe Orek, Telur Dadar Rawis, Sambal Matah, Kerupuk.', 35000, 200, 'images/menu/nasi-bakar-bali-sambal-matah.jpg'],
            ['Nasi Box', 'Nasi Bogana', 'Nasi Putih, Empal Suwir, Ayam Suwir Serundeng, Tempe Orek, Mie Goreng, Telur Bacem, Tumis Kacang Panjang, Sambal, Kerupuk.', 35000, 150, 'images/menu/nasi-bogana.jpg'],
            ['Nasi Box', 'Nasi Liwet Ayam', 'Nasi Liwet, Ayam Goreng Sambal Mangga, Tahu Goreng, Tempe Orek, Tumis Daun Pepaya, Sambal, Kerupuk.', 35000, 150, 'images/menu/nasi-liwet-ayam.jpg'],
            ['Nasi Box', 'Nasi Rames Nusartara', 'Nasi Putih, Gurame Goreng Tepung, Tumis Buncis Jagung, Telur Dadar Rawis, Kentang Balado, Sambal, Kerupuk.', 32000, 300, 'images/menu/nasi-rames-nusartara.jpg'],
            ['Prasmanan', 'Paket Prasmanan Standar', 'Nasi, 2 lauk, 1 sayur, kerupuk, buah (per porsi)', 45000, 300, 'images/menu/prasmanan-standar.jpg'],
            ['Prasmanan', 'Paket Prasmanan Premium', 'Nasi, 3 lauk, 2 sayur, sup, kerupuk, buah (per porsi)', 65000, 200, 'images/menu/prasmanan-premium.jpg'],
            ['Snack Box', 'Snack Box Isi 3', 'Pie Buah, Kue Soes, Puding Nusantara dan Air Mineral', 15000, 250, 'images/menu/snack-box-a.jpg'],
            ['Snack Box', 'Snack Box Isi 4', 'Lontong, Gorengan, Kue Bolu, Pie Buah dan Air Mineral', 18000, 250, 'images/menu/snack-box-b.jpg'],
            ['Tumpeng', 'Tumpeng Mini (10 porsi)', 'Tumpeng nasi kuning lengkap dengan lauk pauk', 350000, 30, 'images/menu/tumpeng-mini.jpg'],
            ['Tumpeng', 'Nasi Tumpeng Nusartara 20 Orang', 'Tumpeng nasi kuning lengkap dengan lauk pauk: Nasi Putih, Gurame Sambal Mangga, Sate Ayam, Serundeng Daging, Perkedel Jagung, Mie Goreng, Tumis Daun Pepaya, Sambal.', 1200000, 20, 'images/menu/tumpeng-nusartara-20-orang.jpg'],
            ['Tumpeng', 'Nasi Tumpeng Nusartara 30 Orang', 'Tumpeng nasi kuning lengkap dengan lauk pauk: Nasi Putih, Gurame Sambal Mangga, Sate Ayam, Serundeng Daging, Perkedel Jagung, Mie Goreng, Tumis Daun Pepaya, Sambal.', 1500000, 18, 'images/menu/tumpeng-nusartara-30-orang.jpg'],
            ['Tumpeng', 'Nasi Tumpeng Nusartara 40 Orang', 'Tumpeng nasi kuning lengkap dengan lauk pauk: Nasi Putih, Gurame Sambal Mangga, Sate Ayam, Serundeng Daging, Perkedel Jagung, Mie Goreng, Tumis Daun Pepaya, Sambal.', 1800000, 25, 'images/menu/tumpeng-nusartara-40-orang.jpg'],
        ];

        foreach ($data as [$kat, $nama, $deskripsi, $harga, $stok, $foto]) {
            Menu::updateOrCreate(
                ['nama' => $nama], // Patokan pencarian data lama
                [
                    'kategori_menu_id' => $kategori[$kat],
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                    'foto' => $foto,
                    'stok_porsi' => $stok,
                    'tersedia' => true,
                ]
            );
        }
    }
}