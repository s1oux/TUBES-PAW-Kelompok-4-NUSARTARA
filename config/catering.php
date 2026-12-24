<?php

return [
    // Minimal total porsi dalam satu pesanan
    'min_porsi' => 20,

    // Pesanan minimal dibuat H-2 sebelum tanggal acara
    'min_hari_kirim' => 2,

    // Awalan kode pesanan, contoh: CBS-20261129-0001
    'prefix_kode' => 'CBS',

    // Persentase DP dari total pesanan
    'dp_persen' => 50,

    // Informasi pembayaran yang ditampilkan ke pelanggan
    'pembayaran' => [
        'bank_nama' => 'Bank BCA',
        'bank_rekening' => '1234567890',
        'bank_atas_nama' => 'Catering Bu Sar / NUSARTARA',
        'qris_nama' => 'NUSARTARA Catering',
    ],
];
