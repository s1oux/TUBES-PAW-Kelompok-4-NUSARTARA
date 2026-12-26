<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\RiwayatStatus;
use Illuminate\Database\Seeder;

/**
 * Data contoh acak
 */
class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggan = Pelanggan::first();
        $menus = Menu::orderBy('id')->get();

        if (! $pelanggan || $menus->count() < 3) {
            return;
        }

        $statusList = ['selesai', 'diproses', 'selesai', 'dibatalkan', 'siap_dikirim', 'menunggu_konfirmasi', 'selesai', 'selesai'];
        shuffle($statusList);

        $pilihanJam = ['08:30:00', '09:45:00', '10:15:00', '11:30:00', '12:45:00', '13:15:00', '14:30:00', '16:00:00', '17:30:00', '18:45:00', '19:15:00'];
        $metodeList = ['qris', 'transfer_bank'];
        $catatanList = [null, null, 'Mohon dikirim tepat waktu', 'Tanpa sambal terlalu pedas', 'Kemasan dipisah per lantai', null];

        // buat data acak
        $hariAcak = collect(range(1, 45))->shuffle()->take(8)->values();

        foreach ($hariAcak as $i => $hariLalu) {
            $jamPesan = random_int(7, 21);
            $menitPesan = random_int(0, 59);
            $tgl = now()->subDays($hariLalu)->setTime($jamPesan, $menitPesan, random_int(0, 59));

            $status = $statusList[$i];
            $tglAcara = $tgl->copy()->addDays(random_int(2, 12))->toDateString();
            $jamAcara = $pilihanJam[array_rand($pilihanJam)];
            $metode = $metodeList[array_rand($metodeList)];

            // status bayar & verifikasi sinkron dengan status pesanan
            if ($status === 'selesai') {
                $statusBayar = 'lunas';
                $jenisBayar = random_int(0, 1) ? 'lunas' : 'dp';
                $statusVerifikasi = 'terverifikasi';
                $catatanVerifikasi = 'Pembayaran sudah diverifikasi.';
            } elseif ($status === 'dibatalkan') {
                $statusBayar = 'belum_bayar';
                $jenisBayar = random_int(0, 1) ? 'dp' : 'lunas';
                $statusVerifikasi = 'ditolak';
                $catatanVerifikasi = 'Pesanan dibatalkan.';
            } elseif ($status === 'siap_dikirim' || $status === 'diproses') {
                $statusBayar = random_int(0, 1) ? 'dp' : 'lunas';
                $jenisBayar = $statusBayar;
                $statusVerifikasi = 'terverifikasi';
                $catatanVerifikasi = null;
            } else {
                $statusBayar = 'belum_bayar';
                $jenisBayar = random_int(0, 1) ? 'dp' : 'lunas';
                $statusVerifikasi = 'belum_upload';
                $catatanVerifikasi = null;
            }

            $pesanan = new Pesanan([
                'kode_pesanan' => 'CBS-' . $tgl->format('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
                'pelanggan_id' => $pelanggan->id,
                'tanggal_acara' => $tglAcara,
                'jam_acara' => $jamAcara,
                'alamat_antar' => $pelanggan->alamat,
                'catatan' => $catatanList[array_rand($catatanList)],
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

            $jumlahItem = random_int(1, 3);
            $menuTerpilih = $menus->shuffle()->take($jumlahItem);
            $total = 0;

            foreach ($menuTerpilih as $menu) {
                $isTumpengBesar = str_contains($menu->nama, 'Tumpeng');
                $qty = $isTumpengBesar ? random_int(1, 3) : random_int(10, 45);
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
            $pesanan->update([
                'total' => $total,
                'nominal_bayar' => $nominalBayar,
            ]);

            $riwayat = new RiwayatStatus(['pesanan_id' => $pesanan->id, 'user_id' => null, 'status' => 'menunggu_konfirmasi']);
            $riwayat->created_at = $tgl;
            $riwayat->save();

            if ($status !== 'menunggu_konfirmasi') {
                $urutan = match ($status) {
                    'diproses' => ['diproses'],
                    'siap_dikirim' => ['diproses', 'siap_dikirim'],
                    'selesai' => ['diproses', 'siap_dikirim', 'selesai'],
                    'dibatalkan' => ['dibatalkan'],
                    default => [],
                };

                $waktuLangkah = $tgl->copy();
                foreach ($urutan as $st) {
                    $waktuLangkah = $waktuLangkah->copy()->addHours(random_int(2, 18))->addMinutes(random_int(5, 50));
                    $r = new RiwayatStatus(['pesanan_id' => $pesanan->id, 'user_id' => null, 'status' => $st]);
                    $r->created_at = $waktuLangkah;
                    $r->save();
                }
            }
        }
    }
}
