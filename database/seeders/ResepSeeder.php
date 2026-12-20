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
            'Nasi Box Ayam Bakar' => ['Beras' => 0.15, 'Ayam' => 0.15, 'Minyak Goreng' => 0.03, 'Bumbu Dapur (paket)' => 0.05],
            'Nasi Box Rendang' => ['Beras' => 0.15, 'Daging Sapi' => 0.10, 'Minyak Goreng' => 0.03, 'Bumbu Dapur (paket)' => 0.05],
            'Nasi Box Ikan Goreng' => ['Beras' => 0.15, 'Minyak Goreng' => 0.05, 'Bumbu Dapur (paket)' => 0.05],
            'Paket Prasmanan Standar' => ['Beras' => 0.20, 'Ayam' => 0.12, 'Telur' => 1, 'Minyak Goreng' => 0.04, 'Bumbu Dapur (paket)' => 0.08],
            'Paket Prasmanan Premium' => ['Beras' => 0.20, 'Ayam' => 0.15, 'Daging Sapi' => 0.12, 'Telur' => 1, 'Minyak Goreng' => 0.05, 'Bumbu Dapur (paket)' => 0.10],
            'Snack Box A' => ['Gula Pasir' => 0.03, 'Telur' => 0.5, 'Minyak Goreng' => 0.02],
            'Snack Box B' => ['Gula Pasir' => 0.04, 'Telur' => 0.5, 'Minyak Goreng' => 0.02],
            'Tumpeng Mini (10 porsi)' => ['Beras' => 1.5, 'Ayam' => 1.0, 'Telur' => 10, 'Minyak Goreng' => 0.3, 'Bumbu Dapur (paket)' => 0.5],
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

                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahan->id,
                    'takaran_per_porsi' => $takaran,
                ]);
            }
        }
    }
}
