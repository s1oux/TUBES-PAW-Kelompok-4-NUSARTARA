<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\RiwayatStatus;
use Illuminate\Database\Seeder;

/**
 * Data contoh supaya dashboard dan laporan tidak kosong saat demo.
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

        $statusList = ['selesai', 'selesai', 'selesai', 'siap_dikirim', 'diproses', 'menunggu_konfirmasi', 'dibatalkan', 'selesai'];
        $bayarList = ['lunas', 'lunas', 'dp', 'dp', 'belum_bayar', 'belum_bayar', 'belum_bayar', 'lunas'];

        for ($i = 0; $i < 8; $i++) {
            $tgl = now()->subDays($i * 3 + 1)->setTime(10, 0);
            $status = $statusList[$i];

            $pesanan = new Pesanan([
                'kode_pesanan' => 'CBS-' . $tgl->format('Ymd') . '-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'pelanggan_id' => $pelanggan->id,
                'tanggal_acara' => $tgl->copy()->addDays(4)->toDateString(),
                'jam_acara' => '12:00:00',
                'alamat_antar' => $pelanggan->alamat,
                'catatan' => null,
                'total' => 0,
                'status' => $status,
                'status_bayar' => $bayarList[$i],
            ]);
            $pesanan->created_at = $tgl;
            $pesanan->updated_at = $tgl;
            $pesanan->save();

            $total = 0;
            foreach ([$menus[$i % $menus->count()], $menus[($i + 2) % $menus->count()]] as $n => $menu) {
                $qty = 10 + $i + ($n * 5);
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

            $pesanan->update(['total' => $total]);

            $riwayat = new RiwayatStatus(['pesanan_id' => $pesanan->id, 'user_id' => null, 'status' => 'menunggu_konfirmasi']);
            $riwayat->created_at = $tgl;
            $riwayat->save();
        }
    }
}
