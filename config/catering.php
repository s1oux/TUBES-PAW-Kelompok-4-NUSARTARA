<?php

return [
    // Minimal total porsi default (fallback jika slug kategori belum terdaftar)
    'min_porsi' => 20,

    // Minimal pesanan per kategori (kunci = slug nama kategori)
    'min_porsi_per_kategori' => [
        'nasi-box' => 20,
        'snack-box' => 20,
        'prasmanan' => 50,
        'tumpeng' => 1,
    ],

    // Pesanan minimal dibuat H-2 sebelum tanggal acara
    'min_hari_kirim' => 2,

    // Awalan kode pesanan, contoh: CBS-20261129-0001
    'prefix_kode' => 'CBS',

    // Persentase DP dari total pesanan
    'dp_persen' => 50,

    // Informasi pembayaran yang ditampilkan ke pelanggan
    'pembayaran' => [
        'bank_nama' => 'Bank BRI',
        'bank_rekening' => '033901133270503',
        'bank_atas_nama' => 'Catering Bu Sar / NUSARTARA',
        'qris_nama' => 'NUSARTARA Catering',
    ],
];
