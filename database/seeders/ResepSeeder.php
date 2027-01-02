<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class ResepSeeder extends Seeder
{
    public function run(): void
    {
        // menu => [bahan => takaran per 1 porsi]
        $data = [
            'Nasi Bakar Bali Sambal Matah' => [
                'Beras' => 0.15,
                'Ayam' => 0.14,
                'Telur' => 0.5,
                'Minyak Goreng' => 0.03,
                'Bumbu Dapur (paket)' => 0.06,
            ],
            'Nasi Bogana' => [
                'Beras' => 0.15,
                'Daging Sapi' => 0.08,
                'Ayam' => 0.10,
                'Telur' => 1,
                'Minyak Goreng' => 0.04,
                'Bumbu Dapur (paket)' => 0.06,
            ],
            'Nasi Liwet Ayam' => [
                'Beras' => 0.15,
                'Ayam' => 0.15,
                'Minyak Goreng' => 0.04,
                'Bumbu Dapur (paket)' => 0.05,
            ],
            'Nasi Rames Nusartara' => [
                'Beras' => 0.15,
                'Telur' => 0.5,
                'Minyak Goreng' => 0.05,
                'Bumbu Dapur (paket)' => 0.06,
            ],
            'Paket Prasmanan Standar' => [
                'Beras' => 0.20,
                'Ayam' => 0.12,
                'Telur' => 1,
                'Minyak Goreng' => 0.04,
                'Bumbu Dapur (paket)' => 0.08,
            ],
            'Paket Prasmanan Premium' => [
                'Beras' => 0.20,
                'Ayam' => 0.15,
                'Daging Sapi' => 0.12,
                'Telur' => 1,
                'Minyak Goreng' => 0.05,
                'Bumbu Dapur (paket)' => 0.10,
            ],
            'Snack Box Isi 3' => [
                'Gula Pasir' => 0.03,
                'Telur' => 0.5,
                'Minyak Goreng' => 0.02,
            ],
            'Snack Box Isi 4' => [
                'Gula Pasir' => 0.04,
                'Telur' => 0.5,
                'Minyak Goreng' => 0.03,
            ],
            'Tumpeng Mini (10 porsi)' => [
                'Beras' => 1.5,
                'Ayam' => 1.0,
                'Telur' => 10,
                'Minyak Goreng' => 0.3,
                'Bumbu Dapur (paket)' => 0.5,
            ],
            'Nasi Tumpeng Nusartara 20 Orang' => [
                'Beras' => 3.0,
                'Ayam' => 2.0,
                'Daging Sapi' => 1.0,
                'Telur' => 10,
                'Minyak Goreng' => 0.6,
                'Bumbu Dapur (paket)' => 1.0,
            ],
            'Nasi Tumpeng Nusartara 30 Orang' => [
                'Beras' => 4.5,
                'Ayam' => 3.0,
                'Daging Sapi' => 1.5,
                'Telur' => 15,
                'Minyak Goreng' => 0.9,
                'Bumbu Dapur (paket)' => 1.5,
            ],
            'Nasi Tumpeng Nusartara 40 Orang' => [
                'Beras' => 6.0,
                'Ayam' => 4.0,
                'Daging Sapi' => 2.0,
                'Telur' => 20,
                'Minyak Goreng' => 1.2,
                'Bumbu Dapur (paket)' => 2.0,
            ],
        ];

        foreach ($data as $namaMenu => $bahanList) {
            $menu = Menu::firstWhere('nama', $namaMenu);
            if (! $menu) {
                continue;
            }

            foreach ($bahanList as $namaBahan => $takaran) {
                $bahan = BahanBaku::firstWhere('nama', $namaBahan);
                if (! $bahan) {
                    continue;
                }

                Resep::updateOrCreate(
                    ['menu_id' => $menu->id, 'bahan_baku_id' => $bahan->id],
                    ['takaran_per_porsi' => $takaran]
                );
            }
        }
    }
}
