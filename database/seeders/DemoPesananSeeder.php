<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoPesananSeeder extends Seeder
{
    public function run(): void
    {
        $menus = Menu::with('kategori')->orderBy('id')->get();
        if ($menus->isEmpty()) {
            $this->command?->warn('Menu masih kosong. Jalankan MenuSeeder terlebih dahulu.');
            return;
        }

        // 8 pelanggan tambahan (idempotent: tidak menduplikasi jika dijalankan ulang)
        $daftarPelangganBaru = [
            [
                'name' => 'Raka Mahendra',
                'email' => 'raka.mahendra@demo.nusartara.test',
                'no_hp' => '081289001122',
                'alamat' => 'Jl. Kemang Raya No. 18, Jakarta Selatan',
                'created_at' => now()->subDays(95),
            ],
            [
                'name' => 'Nadia Putri Azzahra',
                'email' => 'nadia.azzahra@demo.nusartara.test',
                'no_hp' => '081377889900',
                'alamat' => 'Jl. Bintaro Utama Blok E2 No. 7, Tangerang Selatan',
                'created_at' => now()->subDays(68),
            ],
            [
                'name' => 'Bagas Pratama',
                'email' => 'bagas.pratama@demo.nusartara.test',
                'no_hp' => '085611223344',
                'alamat' => 'Jl. Margonda Raya No. 204, Depok',
                'created_at' => now()->subDays(45),
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahmawati@demo.nusartara.test',
                'no_hp' => '087844556677',
                'alamat' => 'Jl. Tebet Barat Dalam IV No. 12, Jakarta Selatan',
                'created_at' => now()->subDays(28),
            ],
            [
                'name' => 'Dimas Arya Wiguna',
                'email' => 'dimas.wiguna@demo.nusartara.test',
                'no_hp' => '082199887766',
                'alamat' => 'Jl. Boulevard Raya No. 55, Bekasi Selatan',
                'created_at' => now()->subDays(19),
            ],
            [
                'name' => 'Ayu Lestari Ningrum',
                'email' => 'ayu.ningrum@demo.nusartara.test',
                'no_hp' => '085733221100',
                'alamat' => 'Jl. BSD Grand Boulevard Kav. 9, Tangerang',
                'created_at' => now()->subDays(11),
            ],
            [
                'name' => 'Fajar Hidayat',
                'email' => 'fajar.hidayat@demo.nusartara.test',
                'no_hp' => '081966554433',
                'alamat' => 'Jl. Cempaka Putih Tengah No. 31, Jakarta Pusat',
                'created_at' => now()->subDays(5),
            ],
            [
                'name' => 'Tania Kusuma',
                'email' => 'tania.kusuma@demo.nusartara.test',
                'no_hp' => '089512349876',
                'alamat' => 'Jl. Kalibata Timur No. 40, Jakarta Selatan',
                'created_at' => now()->subDays(1),
            ],
        ];

        foreach ($daftarPelangganBaru as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('Password123'),
                    'email_verified_at' => $item['created_at'],
                    'created_at' => $item['created_at'],
                    'updated_at' => $item['created_at'],
                ]
            );

            if ($user->role !== User::ROLE_PELANGGAN) {
                $user->role = User::ROLE_PELANGGAN;
                $user->save();
            }

            Pelanggan::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $item['name'],
                    'no_hp' => $item['no_hp'],
                    'alamat' => $item['alamat'],
                    'created_at' => $item['created_at'],
                    'updated_at' => $item['created_at'],
                ]
            );
        }

        // Ambil semua pelanggan (termasuk 5 pelanggan baru yang sudah kamu buat manual)
        $semuaPelanggan = Pelanggan::orderBy('id')->get()->values();
        if ($semuaPelanggan->isEmpty()) {
            return;
        }

        $prefix = config('catering.prefix_kode', 'NSR');
        $metodeList = ['qris', 'transfer_bank'];
        $jamList = ['08:00:00', '09:30:00', '10:30:00', '11:30:00', '12:00:00', '14:00:00', '16:30:00', '18:30:00'];
        $catatanList = [
            null,
            'Mohon dikirim tepat waktu 30 menit sebelum acara.',
            'Sambal dipisah ya.',
            'Untuk acara rapat kantor lantai 3.',
            'Acara syukuran keluarga.',
            'Tolong sertakan sendok & tisu ekstra.',
        ];

        // 16 pesanan contoh tersebar: hari ini, bulan ini, tahun ini, dan tahun lalu
        $skenario = [
            ['offset_hari' => 0, 'jam_pesan' => '08:15', 'status' => 'menunggu_konfirmasi', 'jenis' => 'dp'],
            ['offset_hari' => 0, 'jam_pesan' => '11:40', 'status' => 'diproses', 'jenis' => 'lunas'],
            ['offset_hari' => 2, 'jam_pesan' => '09:10', 'status' => 'siap_dikirim', 'jenis' => 'lunas'],
            ['offset_hari' => 4, 'jam_pesan' => '14:25', 'status' => 'diproses', 'jenis' => 'dp'],
            ['offset_hari' => 7, 'jam_pesan' => '10:05', 'status' => 'selesai', 'jenis' => 'lunas'],
            ['offset_hari' => 10, 'jam_pesan' => '16:45', 'status' => 'selesai', 'jenis' => 'dp'],
            ['offset_hari' => 15, 'jam_pesan' => '13:20', 'status' => 'dibatalkan', 'jenis' => 'dp'],
            ['offset_hari' => 20, 'jam_pesan' => '09:50', 'status' => 'selesai', 'jenis' => 'lunas'],
            ['offset_hari' => 38, 'jam_pesan' => '15:10', 'status' => 'selesai', 'jenis' => 'lunas'],
            ['offset_hari' => 54, 'jam_pesan' => '11:00', 'status' => 'selesai', 'jenis' => 'dp'],
            ['offset_hari' => 72, 'jam_pesan' => '10:30', 'status' => 'selesai', 'jenis' => 'lunas'],
            ['offset_hari' => 98, 'jam_pesan' => '17:05', 'status' => 'dibatalkan', 'jenis' => 'lunas'],
            ['offset_hari' => 135, 'jam_pesan' => '08:55', 'status' => 'selesai', 'jenis' => 'lunas'],
            ['offset_hari' => 210, 'jam_pesan' => '12:15', 'status' => 'selesai', 'jenis' => 'dp'],
            ['offset_hari' => 380, 'jam_pesan' => '14:00', 'status' => 'selesai', 'jenis' => 'lunas'],
            ['offset_hari' => 420, 'jam_pesan' => '09:30', 'status' => 'selesai', 'jenis' => 'lunas'],
        ];

        $dibuat = 0;

        foreach ($skenario as $idx => $s) {
            [$jam, $menit] = explode(':', $s['jam_pesan']);
            $tgl = now()->subDays($s['offset_hari'])->setTime((int) $jam, (int) $menit, 0);
            $kode = sprintf('%s-%s-DM%02d', $prefix, $tgl->format('Ymd'), $idx + 1);

            if (Pesanan::where('kode_pesanan', $kode)->exists()) {
                continue;
            }

            $pelanggan = $semuaPelanggan[$idx % $semuaPelanggan->count()];
            $status = $s['status'];
            $jenisBayar = $s['jenis'];
            $metode = $metodeList[$idx % count($metodeList)];

            if ($status === 'selesai') {
                $statusBayar = 'lunas';
                $statusVerifikasi = 'terverifikasi';
                $catatanVerifikasi = 'Pembayaran sudah diverifikasi.';
            } elseif ($status === 'dibatalkan') {
                $statusBayar = 'belum_bayar';
                $statusVerifikasi = 'ditolak';
                $catatanVerifikasi = 'Pesanan dibatalkan.';
            } elseif ($status === 'siap_dikirim' || $status === 'diproses') {
                $statusBayar = $jenisBayar;
                $statusVerifikasi = 'terverifikasi';
                $catatanVerifikasi = 'Pembayaran terverifikasi.';
            } else {
                $statusBayar = 'belum_bayar';
                $statusVerifikasi = 'menunggu_verifikasi';
                $catatanVerifikasi = null;
            }

            $tglAcara = $s['offset_hari'] === 0 && $status === 'diproses'
                ? today()->toDateString()
                : $tgl->copy()->addDays(2 + ($idx % 7))->toDateString();

            $pesanan = new Pesanan([
                'kode_pesanan' => $kode,
                'pelanggan_id' => $pelanggan->id,
                'tanggal_acara' => $tglAcara,
                'jam_acara' => $jamList[$idx % count($jamList)],
                'alamat_antar' => $pelanggan->alamat ?: 'Jl. Contoh Alamat No. 1, Jakarta',
                'catatan' => $catatanList[$idx % count($catatanList)],
                'total' => 0,
                'status' => $status,
                'status_bayar' => $statusBayar,
                'jenis_bayar' => $jenisBayar,
                'metode_bayar' => $metode,
                'nominal_bayar' => 0,
                'status_verifikasi' => $statusVerifikasi,
                'catatan_verifikasi' => $catatanVerifikasi,
            ]);
            $pesanan->created_at = $tgl;
            $pesanan->updated_at = $tgl;
            $pesanan->save();

            $menuDipilih = $menus->shuffle()->take(($idx % 2) + 1);
            $total = 0;

            foreach ($menuDipilih as $menu) {
                $slugKategori = strtolower($menu->kategori?->slug ?? $menu->kategori?->nama ?? '');
                if (str_contains($slugKategori, 'tumpeng') || str_contains(strtolower($menu->nama), 'tumpeng')) {
                    $qty = random_int(1, 2);
                } elseif (str_contains($slugKategori, 'prasmanan') || str_contains(strtolower($menu->nama), 'prasmanan')) {
                    $qty = random_int(50, 80);
                } else {
                    $qty = random_int(20, 45);
                }

                $subtotal = (float) $menu->harga * $qty;
                $total += $subtotal;

                PesananDetail::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'nama_menu' => $menu->nama,
                    'harga' => $menu->harga,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            $nominalBayar = $jenisBayar === 'dp' ? round($total * 0.5, 2) : $total;
            $pesanan->timestamps = false;
            $pesanan->update([
                'total' => $total,
                'nominal_bayar' => $nominalBayar,
            ]);

            $riwayatAwal = new RiwayatStatus([
                'pesanan_id' => $pesanan->id,
                'user_id' => null,
                'status' => 'menunggu_konfirmasi',
            ]);
            $riwayatAwal->created_at = $tgl;
            $riwayatAwal->save();

            $urutan = match ($status) {
                'diproses' => ['diproses'],
                'siap_dikirim' => ['diproses', 'siap_dikirim'],
                'selesai' => ['diproses', 'siap_dikirim', 'selesai'],
                'dibatalkan' => ['dibatalkan'],
                default => [],
            };

            $waktu = Carbon::parse($tgl);
            foreach ($urutan as $st) {
                $waktu = $waktu->copy()->addHours(random_int(1, 6))->addMinutes(random_int(5, 45));
                $r = new RiwayatStatus([
                    'pesanan_id' => $pesanan->id,
                    'user_id' => null,
                    'status' => $st,
                ]);
                $r->created_at = $waktu;
                $r->save();
            }

            $dibuat++;
        }

        $this->command?->info("Berhasil menambahkan {$dibuat} pesanan demo untuk {$semuaPelanggan->count()} pelanggan.");
    }
}
