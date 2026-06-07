<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Setting;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function getSettings() {
        return Setting::all()->pluck('value', 'key')->toArray();
    }

    private function hitungDiskon($subtotal) {
        if (!Auth::check()) return [0, '', 0];
        try {
            $orderCount = Pesanan::where('user_id', Auth::id())->count();
        } catch (\Exception $e) {
            $orderCount = 0;
        }
        if ($orderCount === 0) return [round($subtotal * 20 / 100), 'Diskon Pengguna Baru (20%)', $orderCount];
        if ($orderCount >= 5) return [round($subtotal * 10 / 100), 'Diskon Pelanggan Setia (10%)', $orderCount];
        return [0, '', $orderCount];
    }

    // ── Buy Now (langsung dari halaman produk) ───────────────
    public function buyNow(Request $request, $slug) {
        $produk   = Produk::where('slug', $slug)->where('is_active', 1)->firstOrFail();
        $ukuran   = $request->get('ukuran', '-');
        $qty      = max(1, (int) $request->get('qty', 1));
        $settings = $this->getSettings();

        $items = [[
            'nama'        => $produk->nama,
            'slug'        => $produk->slug,
            'kategori'    => ucfirst(str_replace('-', ' ', $produk->kategori)),
            'gambar'      => $produk->gambar,
            'harga'       => $produk->harga,
            'harga_coret' => $produk->harga_coret,
            'jumlah'      => $qty,
            'ukuran'      => $ukuran ?: '-',
            'warna'       => '-',
            'url'         => route('produk.detail', $produk->slug),
        ]];

        $subtotal = $produk->harga * $qty;
        [$diskon, $diskonLabel, $userOrderCount] = $this->hitungDiskon($subtotal);
        $total = $subtotal - $diskon;

        return view('checkout', compact(
            'items', 'subtotal', 'diskon', 'diskonLabel',
            'total', 'settings', 'userOrderCount'
        ));
    }

    // ── Dari Keranjang (baca session, bukan DB) ──────────────
    public function fromCart() {
        if (!Auth::check()) return redirect()->route('login');

        $cartSession = session('cart', []);

        if (empty($cartSession)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong!');
        }

        $settings = $this->getSettings();
        $items    = [];
        $subtotal = 0;

        foreach ($cartSession as $key => $c) {
            $items[] = [
                'nama'        => $c['nama'],
                'slug'        => $c['slug'],
                'kategori'    => ucfirst(str_replace('-', ' ', $c['kategori'])),
                'gambar'      => $c['gambar'],
                'harga'       => $c['harga'],
                'harga_coret' => $c['harga_coret'] ?? null,
                'jumlah'      => $c['jumlah'],
                'ukuran'      => $c['ukuran'] ?? '-',
                'warna'       => $c['warna'] ?? '-',
                'url'         => $c['url'] ?? route('produk.detail', $c['slug']),
            ];
            $subtotal += $c['harga'] * $c['jumlah'];
        }

        [$diskon, $diskonLabel, $userOrderCount] = $this->hitungDiskon($subtotal);
        $total = $subtotal - $diskon;

        return view('checkout', compact(
            'items', 'subtotal', 'diskon', 'diskonLabel',
            'total', 'settings', 'userOrderCount'
        ));
    }

    // ── Simpan Pesanan ───────────────────────────────────────
    public function store(Request $request) {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
        }

        $request->validate([
            'nama'      => 'required|string|max:255',
            'no_hp'     => 'required|string|max:20',
            'alamat'    => 'required|string',
            'kota'      => 'nullable|string|max:100',
            'ekspedisi' => 'nullable|string|max:100',
            'catatan'   => 'nullable|string|max:500',
        ]);

        try {
            $items    = session('checkout_items', []);
            $subtotal = session('checkout_subtotal', 0);
            $diskon   = session('checkout_diskon', 0);
            $total    = session('checkout_total', 0);
            $diskonLabel = '';

            // Ambil dari session cart kalau checkout_items kosong
            if (empty($items)) {
                $cartSession = session('cart', []);

                if (empty($cartSession)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Keranjang kosong, tidak ada yang bisa dipesan.',
                    ], 422);
                }

                foreach ($cartSession as $key => $c) {
                    $items[] = [
                        'nama'     => $c['nama'],
                        'slug'     => $c['slug'],
                        'kategori' => $c['kategori'],
                        'gambar'   => $c['gambar'],
                        'harga'    => $c['harga'],
                        'jumlah'   => $c['jumlah'],
                        'ukuran'   => $c['ukuran'] ?? '-',
                        'warna'    => $c['warna'] ?? '-',
                    ];
                    $subtotal += $c['harga'] * $c['jumlah'];
                }

                [$diskon, $diskonLabel, ] = $this->hitungDiskon($subtotal);
                $total = $subtotal - $diskon;
            }

            // Gabungkan kota ke alamat
            $alamatLengkap = $request->alamat;
            if ($request->kota) {
                $alamatLengkap = $request->kota . ' — ' . $request->alamat;
            }

            // Generate nomor pesanan unik
            $nomorPesanan = 'VEL-' . strtoupper(Str::random(8));
            while (Pesanan::where('nomor_pesanan', $nomorPesanan)->exists()) {
                $nomorPesanan = 'VEL-' . strtoupper(Str::random(8));
            }

            // Simpan pesanan utama
            $pesanan = Pesanan::create([
                'nomor_pesanan' => $nomorPesanan,
                'user_id'       => Auth::id(),
                'nama_penerima' => $request->nama,
                'no_hp'         => $request->no_hp,
                'alamat'        => $alamatLengkap,
                'ekspedisi'     => $request->ekspedisi ?? 'Transfer BRI',
                'catatan'       => $request->catatan,
                'subtotal'      => $subtotal,
                'diskon'        => $diskon,
                'diskon_label'  => $diskonLabel,
                'total'         => $total,
                'status'        => 'pending',
            ]);

            // Simpan detail produk — pakai nama kolom sesuai model DetailPesanan
            foreach ($items as $item) {
                DetailPesanan::create([
                    'pesanan_id'  => $pesanan->id,
                    'nama_produk' => $item['nama'],
                    'slug_produk' => $item['slug'] ?? '',       // <-- slug_produk bukan slug
                    'kategori'    => $item['kategori'] ?? '',
                    'gambar'      => $item['gambar'] ?? '',
                    'harga_satuan'=> $item['harga'],             // <-- harga_satuan bukan harga
                    'jumlah'      => $item['jumlah'],
                    'ukuran'      => $item['ukuran'] ?? '-',
                    'warna'       => $item['warna'] ?? '-',
                    'subtotal'    => $item['harga'] * $item['jumlah'],
                ]);
            }

            // Kosongkan session cart dan checkout setelah berhasil
            session()->forget('cart');
            session()->forget(['checkout_items', 'checkout_subtotal', 'checkout_diskon', 'checkout_total']);

            return response()->json([
                'success'       => true,
                'nomor_pesanan' => $nomorPesanan,
                'message'       => 'Pesanan berhasil disimpan!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pesanan: ' . $e->getMessage(),
            ], 500);
        }
    }
}