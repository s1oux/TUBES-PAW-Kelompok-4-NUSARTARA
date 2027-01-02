<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ---------- BAHAN PRIMER (terukur per porsi / resep) ----------
            ['Beras', 'kg', 'primer', 80, 30],
            ['Ayam', 'kg', 'primer', 12, 20],              // contoh stok menipis
            ['Daging Sapi', 'kg', 'primer', 25, 15],
            ['Telur', 'butir', 'primer', 200, 100],
            ['Ikan Gurame', 'kg', 'primer', 18, 10],       // Nasi Rames & Tumpeng
            ['Tempe', 'papan', 'primer', 45, 15],          // Nasi Bakar, Bogana, Liwet
            ['Tahu', 'potong', 'primer', 120, 40],         // Nasi Liwet & Prasmanan
            ['Kentang', 'kg', 'primer', 22, 10],           // Nasi Rames (Kentang Balado)
            ['Mie Telur', 'kg', 'primer', 16, 8],          // Nasi Bogana & Tumpeng
            ['Sayuran Segar', 'kg', 'primer', 28, 12],     // Kacang panjang, buncis, daun pepaya, jagung
            ['Tepung Terigu', 'kg', 'primer', 30, 10],     // Snack Box (Pie, Soes, Bolu) & gorengan
            ['Buah Segar (Potong)', 'kg', 'primer', 15, 8], // Pie Buah & Prasmanan
            ['Air Mineral Gelas', 'dus', 'primer', 14, 6], // Snack Box Isi 3 & Isi 4

            // ---------- BAHAN SEKUNDER (pemakaian harian & pelengkap) ----------
            ['Minyak Goreng', 'liter', 'sekunder', 6, 10],       // contoh stok menipis
            ['Gula Pasir', 'kg', 'sekunder', 20, 10],
            ['Bumbu Dapur (paket)', 'paket', 'sekunder', 40, 15],
            ['Garam & Penyedap', 'kg', 'sekunder', 10, 4],
            ['Santan Kemasan', 'liter', 'sekunder', 18, 8],       // Tumpeng & Nasi Liwet
            ['Kunyit & Bumbu Kuning', 'paket', 'sekunder', 25, 10], // Tumpeng
            ['Sambal & Cabai Segar', 'kg', 'sekunder', 12, 6],    // Sambal Matah, Mangga, Balado
            ['Margarin & Susu Cair', 'liter', 'sekunder', 9, 5],  // Snack Box (Kue Soes, Bolu, Puding)
            ['Kerupuk Mentah', 'kg', 'sekunder', 14, 6],          // Pelengkap Nasi Box & Prasmanan
            ['Daun Pisang & Tampah Bambu', 'set', 'sekunder', 20, 8], // Nasi Bakar & Tumpeng
            ['Kotak Nasi & Snack Box', 'pcs', 'sekunder', 400, 150],  // Kemasan Nasi Box & Snack Box
        ];

        foreach ($data as [$nama, $satuan, $tipe, $stok, $min]) {
            BahanBaku::updateOrCreate(
                ['nama' => $nama],
                [
                    'satuan' => $satuan,
                    'tipe' => $tipe,
                    'stok' => $stok,
                    'stok_minimum' => $min,
                ]
            );
        }
    }
}
