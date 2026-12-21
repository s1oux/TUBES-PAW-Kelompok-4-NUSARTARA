<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = $this->pelangganSaya($request);

        $pesanan = Pesanan::where('pelanggan_id', $pelanggan->id)
            ->withSum('detail as total_porsi', 'qty')
            ->when($request->filled('q'), fn ($q) => $q->where('kode_pesanan', 'like', '%' . $request->q . '%'))
            ->when(array_key_exists((string) $request->status, Pesanan::STATUS), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.index', compact('pesanan'));
    }

    public function create(Request $request)
    {
        $pelanggan = $this->pelangganSaya($request);

        return view('pesanan.create', [
            'menu' => Menu::with('kategori')->bisaDipesan()->orderBy('kategori_menu_id')->orderBy('nama')->get(),
            'pilihan' => (int) $request->query('menu'),
            'minPorsi' => (int) config('catering.min_porsi'),
            'tanggalMin' => today()->addDays((int) config('catering.min_hari_kirim')),
            'pelanggan' => $pelanggan,
        ]);
    }

    public function store(Request $request)
    {
        $pelanggan = $this->pelangganSaya($request);
        $minPorsi = (int) config('catering.min_porsi');
        $minHari = (int) config('catering.min_hari_kirim');

        $data = $request->validate([
            'tanggal_acara' => ['required', 'date', 'after_or_equal:' . today()->addDays($minHari)->toDateString()],
            'jam_acara' => ['required', 'date_format:H:i'],
            'alamat_antar' => ['required', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ], [
            'tanggal_acara.after_or_equal' => "Pesanan minimal dibuat H-{$minHari}. Tanggal acara paling cepat " . today()->addDays($minHari)->translatedFormat('d F Y') . '.',
        ]);

        // [menu_id => qty], hanya yang qty > 0
        $items = collect($data['items'])->map(fn ($q) => (int) $q)->filter(fn ($q) => $q > 0);
        $totalPorsi = $items->sum();

        if ($totalPorsi < $minPorsi) {
            throw ValidationException::withMessages([
                'items' => "Minimal pemesanan adalah {$minPorsi} porsi. Saat ini baru {$totalPorsi} porsi.",
            ]);
        }

        $pesanan = DB::transaction(function () use ($items, $data, $pelanggan, $request) {
            $menus = Menu::whereIn('id', $items->keys())->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            $baris = [];

            foreach ($items as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (! $menu || ! $menu->tersedia) {
                    throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak tersedia. Silakan muat ulang halaman.']);
                }
                if ($qty > $menu->stok_porsi) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$menu->nama} tidak mencukupi (sisa {$menu->stok_porsi} porsi).",
                    ]);
                }

                $subtotal = (float) $menu->harga * $qty;
                $total += $subtotal;
                $baris[] = [
                    'menu' => $menu,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            $pesanan = Pesanan::create([
                'kode_pesanan' => Pesanan::buatKode(),
                'pelanggan_id' => $pelanggan->id,
                'tanggal_acara' => $data['tanggal_acara'],
                'jam_acara' => $data['jam_acara'],
                'alamat_antar' => $data['alamat_antar'],
                'catatan' => $data['catatan'] ?? null,
                'total' => $total,
                'status' => 'menunggu_konfirmasi',
                'status_bayar' => 'belum_bayar',
            ]);

            foreach ($baris as $b) {
                PesananDetail::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $b['menu']->id,
                    'nama_menu' => $b['menu']->nama,
                    'harga' => $b['menu']->harga,
                    'qty' => $b['qty'],
                    'subtotal' => $b['subtotal'],
                ]);

                $b['menu']->decrement('stok_porsi', $b['qty']);
            }

            $pesanan->riwayatStatus()->create([
                'user_id' => $request->user()->id,
                'status' => 'menunggu_konfirmasi',
            ]);

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil dibuat. Mohon tunggu konfirmasi dari tim catering.');
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        $this->pastikanMilikSaya($request, $pesanan);
        $pesanan->load(['detail', 'riwayatStatus', 'pelanggan']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function batal(Request $request, Pesanan $pesanan)
    {
        $this->pastikanMilikSaya($request, $pesanan);

        if ($pesanan->status !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Pesanan yang sudah diproses tidak bisa dibatalkan sendiri. Silakan hubungi kami.');
        }

        try {
            $pesanan->ubahStatus('dibatalkan', $request->user()->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    private function pelangganSaya(Request $request): Pelanggan
    {
        $user = $request->user();

        return $user->pelanggan ?? $user->pelanggan()->create([
            'nama' => $user->name,
            'no_hp' => '-',
            'alamat' => '-',
        ]);
    }

    private function pastikanMilikSaya(Request $request, Pesanan $pesanan): void
    {
        abort_unless($pesanan->pelanggan?->user_id === $request->user()->id, 404);
    }
}
