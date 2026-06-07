<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // ── Helper: ambil semua settings ──────────────────────────
    private function getSettings(): array
    {
        $settings = [];
        foreach (Setting::all() as $s) {
            $settings[$s->key] = $s->value;
        }
        return $settings;
    }

    // ── Helper: hitung diskon ──────────────────────────────────
    private function hitungDiskon(int $subtotal, int $userOrderCount): array
    {
        $diskon = 0;
        $diskonLabel = '';
        if (Auth::check()) {
            if ($userOrderCount === 0) {
                $diskon = round($subtotal * 0.20);
                $diskonLabel = 'Diskon Pengguna Baru (20%)';
            } elseif ($userOrderCount >= 5) {
                $diskon = round($subtotal * 0.10);
                $diskonLabel = 'Diskon Pelanggan Setia (10%)';
            }
        }
        return [$diskon, $diskonLabel];
    }

    // ─────────────────────────────────────────────────────────
    //  HALAMAN UTAMA
    // ─────────────────────────────────────────────────────────
    public function index()
    {
        $produk       = Produk::where('is_active', 1)->orderBy('created_at', 'desc')->get();
        $bestSeller   = Produk::where('is_active', 1)->where('is_best_seller', 1)->latest()->get();
        $kategoris    = Kategori::orderBy('nama')->get();
        $testimonials = Testimonial::where('status', 'approved')->latest()->get();
        $settings     = $this->getSettings();

        return view('home', compact('produk', 'bestSeller', 'kategoris', 'testimonials', 'settings'));
    }

    // ─────────────────────────────────────────────────────────
    //  DETAIL PRODUK
    // ─────────────────────────────────────────────────────────
    public function detail($slug)
    {
        $produk = Produk::where('slug', $slug)->where('is_active', 1)->firstOrFail();

        $galeriRaw = $produk->galeri;
        if (!$galeriRaw) {
            $galeri = [];
        } else {
            $galeriRaw = is_array($galeriRaw) ? $galeriRaw : json_decode($galeriRaw, true);
            $galeri = array_values(array_filter(array_map(function ($item) {
                if (is_array($item)) {
                    return ['url' => $item['url'] ?? '', 'desc' => $item['desc'] ?? ''];
                }
                return ['url' => (string) $item, 'desc' => ''];
            }, $galeriRaw ?? [])));
        }

        $produkLain = Produk::where('kategori', $produk->kategori)
                              ->where('slug', '!=', $slug)
                              ->where('is_active', 1)
                              ->limit(4)
                              ->get();

        $settings = $this->getSettings();

        return view('product-detail', compact('produk', 'galeri', 'produkLain', 'settings'));
    }

    // ─────────────────────────────────────────────────────────
    //  HALAMAN CHECKOUT
    // ─────────────────────────────────────────────────────────
    public function checkout()
    {
        // Wajib login
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Silakan login terlebih dahulu untuk melanjutkan checkout.');
        }

        $settings = $this->getSettings();
        $items    = session('cart', []);

        if (empty($items)) {
            return redirect()->route('cart')->with('info', 'Keranjang belanja masih kosong.');
        }

        $subtotal       = array_sum(array_map(fn($i) => $i['harga'] * $i['jumlah'], $items));
        $userOrderCount = Pesanan::where('user_id', Auth::id())->count();

        [$diskon, $diskonLabel] = $this->hitungDiskon($subtotal, $userOrderCount);
        $total = $subtotal - $diskon;

        return view('checkout', compact('settings', 'userOrderCount', 'items', 'subtotal', 'diskon', 'diskonLabel', 'total'));
    }

    // ─────────────────────────────────────────────────────────
    //  SIMPAN PESANAN KE DATABASE (dipanggil sebelum buka WA)
    // ─────────────────────────────────────────────────────────
    public function storePesanan(Request $request)
    {
        // Wajib login
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
        }

        $request->validate([
            'nama'      => 'required|string|max:100',
            'no_hp'     => 'required|string|max:20',
            'alamat'    => 'required|string',
            'ekspedisi' => 'nullable|string',
            'catatan'   => 'nullable|string',
        ]);

        $items = session('cart', []);
        if (empty($items)) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong.'], 422);
        }

        $subtotal       = array_sum(array_map(fn($i) => $i['harga'] * $i['jumlah'], $items));
        $userOrderCount = Pesanan::where('user_id', Auth::id())->count();

        [$diskon, $diskonLabel] = $this->hitungDiskon($subtotal, $userOrderCount);
        $total = $subtotal - $diskon;

        // Nomor pesanan unik
        $nomorPesanan = 'VEL-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));

        // Simpan header pesanan
        $pesanan = Pesanan::create([
            'user_id'       => Auth::id(),
            'nomor_pesanan' => $nomorPesanan,
            'nama_penerima' => $request->nama,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
            'ekspedisi'     => $request->ekspedisi ?? 'JNE',
            'catatan'       => $request->catatan ?? '',
            'subtotal'      => $subtotal,
            'diskon'        => $diskon,
            'diskon_label'  => $diskonLabel,
            'total'         => $total,
            'status'        => 'pending',
        ]);

        // Simpan tiap item ke detail_pesanans
        foreach ($items as $item) {
            DetailPesanan::create([
                'pesanan_id'   => $pesanan->id,
                'nama_produk'  => $item['nama'],
                'slug_produk'  => $item['slug'],
                'kategori'     => $item['kategori'] ?? '',
                'gambar'       => $item['gambar'] ?? '',
                'ukuran'       => $item['ukuran'] ?? 'M',
                'warna'        => $item['warna'] ?? '-',
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $item['harga'] * $item['jumlah'],
            ]);
        }

        // Kosongkan keranjang
        session()->forget('cart');

        return response()->json([
            'success'       => true,
            'pesanan_id'    => $pesanan->id,
            'nomor_pesanan' => $nomorPesanan,
        ]);
    }

    // ─────────────────────────────────────────────────────────
    //  SUBMIT TESTIMONI
    // ─────────────────────────────────────────────────────────
    public function submitTestimoni(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'nullable|email',
            'produk'  => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
            'message' => 'required|string|min:5',
        ]);

        Testimonial::create([
            'name'    => $request->name,
            'email'   => $request->email ?? null,
            'produk'  => $request->produk,
            'rating'  => $request->rating,
            'message' => $request->message,
            'status'  => 'pending',
        ]);

        return back()->with('success', 'Terima kasih! Testimoni akan ditinjau terlebih dahulu.');
    }

    // ─────────────────────────────────────────────────────────
    //  SEARCH
    // ─────────────────────────────────────────────────────────
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $produk = Produk::where('is_active', 1)
            ->where(function ($query) use ($q) {
                $query->where('nama', 'like', "%{$q}%")
                      ->orWhere('slug', 'like', "%{$q}%")
                      ->orWhere('kategori', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('search', compact('produk', 'q'));
    }
}