<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Beras', 'kg', 80, 30],
            ['Ayam', 'kg', 12, 20],      // sengaja di bawah minimum (contoh stok menipis)
            ['Daging Sapi', 'kg', 25, 15],
            ['Telur', 'butir', 200, 100],
            ['Minyak Goreng', 'liter', 6, 10], // sengaja di bawah minimum
            ['Gula Pasir', 'kg', 20, 10],
            ['Bumbu Dapur (paket)', 'paket', 40, 15],
        ];

        foreach ($data as [$nama, $satuan, $stok, $min]) {
            BahanBaku::create([
                'nama' => $nama,
                'satuan' => $satuan,
                'stok' => $stok,
                'stok_minimum' => $min,
            ]);
        }
    }
}
