<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Services\MidtransService;
use App\Services\WhatsAppService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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
            'minPerKategori' => config('catering.min_porsi_per_kategori', []),
            'tanggalMin' => today()->addDays((int) config('catering.min_hari_kirim')),
            'pelanggan' => $pelanggan,
        ]);
    }

    public function store(Request $request, WhatsAppService $whatsapp)
    {
        $pelanggan = $this->pelangganSaya($request);
        $minDefault = (int) config('catering.min_porsi', 20);
        $minPerKategori = config('catering.min_porsi_per_kategori', []);
        $minHari = (int) config('catering.min_hari_kirim');

        $data = $request->validate([
            'tanggal_acara' => ['required', 'date', 'after_or_equal:' . today()->addDays($minHari)->toDateString()],
            'jam_acara' => ['required', 'date_format:H:i'],
            'alamat_antar' => ['required', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'jenis_bayar' => ['required', Rule::in(array_keys(Pesanan::JENIS_BAYAR))],
            'metode_bayar' => ['required', Rule::in(array_keys(Pesanan::METODE_BAYAR))],
            'bukti_bayar' => [
                Rule::requiredIf(fn () => $request->input('metode_bayar') === 'transfer_bank'),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ], [
            'tanggal_acara.after_or_equal' => "Pesanan minimal dibuat H-{$minHari}. Tanggal acara paling cepat " . today()->addDays($minHari)->translatedFormat('d F Y') . '.',
            'jenis_bayar.required' => 'Pilih jenis pembayaran (DP atau Lunas).',
            'metode_bayar.required' => 'Pilih metode pembayaran (QRIS atau Transfer Bank).',
            'bukti_bayar.required' => 'Upload bukti pembayaran terlebih dahulu untuk metode Transfer Bank.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_bayar.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // [menu_id => qty], hanya yang qty > 0
        $items = collect($data['items'])->map(fn ($q) => (int) $q)->filter(fn ($q) => $q > 0);

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal 1 menu terlebih dahulu.',
            ]);
        }

        // Validasi minimal pesanan per kategori
        $menuDipilih = Menu::with('kategori')->whereIn('id', $items->keys())->get()->keyBy('id');
        $qtyPerKategori = [];
        $namaKategori = [];

        foreach ($items as $menuId => $qty) {
            $menu = $menuDipilih->get($menuId);
            if (! $menu) {
                continue;
            }
            $slug = Str::slug($menu->kategori->nama);
            $qtyPerKategori[$slug] = ($qtyPerKategori[$slug] ?? 0) + $qty;
            $namaKategori[$slug] = $menu->kategori->nama;
        }

        foreach ($qtyPerKategori as $slug => $totalKategori) {
            $minKategori = (int) ($minPerKategori[$slug] ?? $minDefault);
            if ($totalKategori < $minKategori) {
                $satuan = $slug === 'tumpeng' ? 'paket' : 'porsi';
                $label = $namaKategori[$slug] ?? $slug;

                throw ValidationException::withMessages([
                    'items' => "Minimal pemesanan kategori {$label} adalah {$minKategori} {$satuan}. Saat ini baru {$totalKategori} {$satuan}.",
                ]);
            }
        }

        $buktiPath = ($data['metode_bayar'] === 'transfer_bank' && $request->hasFile('bukti_bayar'))
            ? $request->file('bukti_bayar')->store('bukti-bayar', 'public')
            : null;
        $statusVerifikasiAwal = $buktiPath ? 'menunggu_verifikasi' : 'belum_upload';

        $pesanan = DB::transaction(function () use ($items, $data, $pelanggan, $request, $buktiPath, $statusVerifikasiAwal) {
            $menus = Menu::whereIn('id', $items->keys())->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            $baris = [];

            foreach ($items as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (! $menu || ! $menu->tersedia) {
                    throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak tersedia. Silakan muat ulang halaman.']);
                }
                if ($qty > $menu->stok_porsi) {
                    $satuan = Str::slug($menu->kategori?->nama ?? '') === 'tumpeng' ? 'paket' : 'porsi';
                    throw ValidationException::withMessages([
                        'items' => "Stok {$menu->nama} tidak mencukupi (sisa {$menu->stok_porsi} {$satuan}).",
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

            $dpPersen = (int) config('catering.dp_persen', 50);
            $nominalBayar = $data['jenis_bayar'] === 'dp'
                ? round($total * $dpPersen / 100, 2)
                : $total;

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
                'jenis_bayar' => $data['jenis_bayar'],
                'metode_bayar' => $data['metode_bayar'],
                'nominal_bayar' => $nominalBayar,
                'bukti_bayar' => $buktiPath,
                'status_verifikasi' => $statusVerifikasiAwal,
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

        $whatsapp->kirimPesananBaru($pesanan);

        $pesanSukses = $data['metode_bayar'] === 'qris'
            ? 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran QRIS melalui Midtrans Sandbox di bawah ini.'
            : 'Pesanan berhasil dibuat. Mohon tunggu konfirmasi dari tim catering.';

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', $pesanSukses);
    }

    public function show(Request $request, Pesanan $pesanan, MidtransService $midtrans)
    {
        $this->pastikanMilikSaya($request, $pesanan);
        $pesanan->load(['detail', 'riwayatStatus', 'pelanggan']);

        return view('pesanan.show', [
            'pesanan' => $pesanan,
            'midtransConfigured' => $midtrans->isConfigured(),
            'midtransClientKey' => $midtrans->clientKey(),
            'midtransSnapUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    public function uploadBukti(Request $request, Pesanan $pesanan, WhatsAppService $whatsapp)
    {
        $this->pastikanMilikSaya($request, $pesanan);

        if ($pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak bisa mengupload bukti pembayaran.');
        }

        $data = $request->validate([
            'jenis_bayar' => ['required', Rule::in(array_keys(Pesanan::JENIS_BAYAR))],
            'metode_bayar' => ['required', Rule::in(array_keys(Pesanan::METODE_BAYAR))],
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'Pilih file bukti pembayaran.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        if ($pesanan->bukti_bayar) {
            Storage::disk('public')->delete($pesanan->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        $dpPersen = (int) config('catering.dp_persen', 50);
        $nominalBayar = $data['jenis_bayar'] === 'dp'
            ? round((float) $pesanan->total * $dpPersen / 100, 2)
            : (float) $pesanan->total;

        $pesanan->update([
            'jenis_bayar' => $data['jenis_bayar'],
            'metode_bayar' => $data['metode_bayar'],
            'nominal_bayar' => $nominalBayar,
            'bukti_bayar' => $path,
            'status_verifikasi' => 'menunggu_verifikasi',
            'catatan_verifikasi' => null,
            'diverifikasi_oleh' => null,
            'diverifikasi_pada' => null,
        ]);

        $whatsapp->kirimUploadBukti($pesanan->fresh(['pelanggan', 'detail']));

        return back()->with('success', 'Bukti pembayaran berhasil diupload dan menunggu verifikasi pemilik.');
    }

    public function batal(Request $request, Pesanan $pesanan, WhatsAppService $whatsapp)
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

        $whatsapp->kirimUpdateStatus($pesanan->fresh(['pelanggan', 'detail']));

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
