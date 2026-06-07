<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Setting;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    // ── Halaman keranjang ───────────────────────────────────
    public function index()
    {
        $cart  = $this->getCart();
        $total = array_sum(array_map(fn($i) => $i['harga'] * $i['jumlah'], $cart));

        $settings = [];
        foreach (Setting::all() as $s) {
            $settings[$s->key] = $s->value;
        }

        return view('cart', compact('cart', 'total', 'settings'));
    }

    // ── Tambah ke keranjang ─────────────────────────────────
    // Menerima JSON body dari fetch()
    public function add(Request $request)
    {
        // Ambil data — support JSON body maupun form data
        $data = $request->json()->all() ?: $request->all();

        $slug   = $data['slug']   ?? null;
        $warna  = $data['warna']  ?? '-';
        $ukuran = $data['ukuran'] ?? 'M';
        $jumlah = (int)($data['jumlah'] ?? 1);

        if (!$slug) {
            return response()->json(['success' => false, 'message' => 'Slug produk tidak ditemukan'], 422);
        }

        $produk = Produk::where('slug', $slug)->where('is_active', 1)->first();

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        $cart = $this->getCart();
        $key  = $produk->slug . '_' . $warna . '_' . $ukuran;

        if (isset($cart[$key])) {
            $cart[$key]['jumlah'] += $jumlah;
        } else {
            $cart[$key] = [
                'key'        => $key,
                'slug'       => $produk->slug,
                'nama'       => $produk->nama,
                'kategori'   => $produk->kategori,
                'gambar'     => $produk->gambar,
                'harga'      => $produk->harga,
                'harga_coret'=> $produk->harga_coret,
                'warna'      => $warna,
                'ukuran'     => $ukuran,
                'jumlah'     => $jumlah,
                'catatan'    => $data['catatan'] ?? '',
                'url'        => route('produk.detail', $produk->slug),
            ];
        }

        $this->saveCart($cart);

        return response()->json([
            'success' => true,
            'count'   => count($cart),
            'message' => 'Produk ditambahkan ke keranjang',
        ]);
    }

    // ── Update jumlah ───────────────────────────────────────
    public function update(Request $request)
    {
        $data   = $request->json()->all() ?: $request->all();
        $cart   = $this->getCart();
        $key    = $data['key'] ?? null;
        $jumlah = (int)($data['jumlah'] ?? 0);

        if ($key && isset($cart[$key])) {
            if ($jumlah <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['jumlah'] = $jumlah;
            }
            $this->saveCart($cart);
        }

        return response()->json(['success' => true, 'count' => count($cart)]);
    }

    // ── Hapus item ──────────────────────────────────────────
    public function remove(Request $request)
    {
        $data = $request->json()->all() ?: $request->all();
        $cart = $this->getCart();
        $key  = $data['key'] ?? null;

        if ($key) unset($cart[$key]);
        $this->saveCart($cart);

        return response()->json(['success' => true, 'count' => count($cart)]);
    }

    // ── Kosongkan keranjang ─────────────────────────────────
    public function clear(Request $request)
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    // ── Jumlah item (badge navbar) ──────────────────────────
    public function count()
    {
        return response()->json(['count' => count($this->getCart())]);
    }
}