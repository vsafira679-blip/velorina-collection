<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Testimonial;
use App\Models\Keuangan;
use App\Models\Setting;
use App\Models\Pesanan;
use App\Models\Notifikasi;
use App\Models\User;

class AdminController extends Controller
{
    // helper: simpan file dan kembalikan path relatif /storage/...
    private function storeFile($file, $folder): string
    {
        return '/storage/' . $file->store($folder, 'public');
    }

    // ── AUTH ────────────────────────────────────────────────
    public function loginForm()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda bukan admin!'])->withInput();
            }
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['email' => 'Email atau password salah!'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ── DASHBOARD ───────────────────────────────────────────
    public function dashboard()
    {
        $totalProduk        = Produk::count();
        $totalTestimoni     = Testimonial::count();
        $ratingRata         = Testimonial::avg('rating') ?? 0;
        $totalPesanan       = Pesanan::count();
        $pesananPending     = Pesanan::where('status', 'pending')->count();
        $pesananProcessing  = Pesanan::where('status', 'processing')->count();
        $pesananCompleted   = Pesanan::where('status', 'completed')->count();
        $pesananSelesai     = $pesananCompleted;
        $pesananCancelled   = Pesanan::where('status', 'cancelled')->count();
        $pesananDibatalkan  = $pesananCancelled;
        $pesananShipped     = Pesanan::where('status', 'shipped')->count();
        $pesananDikirim     = $pesananShipped;
        $totalStok          = Produk::sum('stok') ?? 0;
        $produkAktif        = Produk::where('is_active', 1)->count();
        $recentOrders       = Pesanan::with(['user', 'details'])
                                ->orderBy('created_at', 'desc')
                                ->limit(10)
                                ->get();

        return view('admin.index', compact(
            'totalProduk', 'totalTestimoni', 'ratingRata',
            'totalPesanan', 'pesananPending', 'pesananProcessing',
            'pesananCompleted', 'pesananSelesai',
            'pesananCancelled', 'pesananDibatalkan',
            'pesananShipped',   'pesananDikirim',
            'totalStok', 'produkAktif', 'recentOrders'
        ));
    }

    // ── PESANAN ─────────────────────────────────────────────
    public function pesanan(Request $request)
    {
        $status = $request->get('status', 'all');
        $query  = Pesanan::with('user')->orderBy('created_at', 'desc');
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $pesanans = $query->paginate(15);

        $counts = [
            'all'        => Pesanan::count(),
            'pending'    => Pesanan::where('status', 'pending')->count(),
            'processing' => Pesanan::where('status', 'processing')->count(),
            'completed'  => Pesanan::where('status', 'completed')->count(),
            'cancelled'  => Pesanan::where('status', 'cancelled')->count(),
        ];

        return view('admin.pesanan', compact('pesanans', 'status', 'counts'));
    }

    public function pesananShow($id)
    {
        $pesanan = Pesanan::with('user')->findOrFail($id);
        return response()->json($pesanan);
    }

    public function pesananUpdateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,processing,completed,cancelled']);

        $pesanan    = Pesanan::with('user')->findOrFail($id);
        $statusLama = $pesanan->status;
        $statusBaru = $request->status;

        $pesanan->update(['status' => $statusBaru]);

        if ($pesanan->user_id && $statusBaru !== $statusLama) {
            $pesanMap = [
                'pending'    => ['Pesanan Diterima',   "Pesanan kamu untuk \"{$pesanan->nama_produk}\" sudah kami terima dan sedang menunggu konfirmasi."],
                'processing' => ['Pesanan Diproses',   "Pesanan kamu untuk \"{$pesanan->nama_produk}\" sedang kami proses. Kami akan segera menghubungimu."],
                'completed'  => ['Pesanan Selesai',    "Pesanan kamu untuk \"{$pesanan->nama_produk}\" telah selesai. Terima kasih sudah berbelanja di Velorina!"],
                'cancelled'  => ['Pesanan Dibatalkan', "Pesanan kamu untuk \"{$pesanan->nama_produk}\" telah dibatalkan. Hubungi kami via WhatsApp untuk info lebih lanjut."],
            ];

            if (isset($pesanMap[$statusBaru])) {
                [$judul, $pesan] = $pesanMap[$statusBaru];
                Notifikasi::kirim($pesanan->user_id, $judul, $pesan, 'pesanan', $pesanan->id);
            }
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate!');
    }

    public function pesananHapus($id)
    {
        Pesanan::findOrFail($id)->delete();
        return redirect()->route('admin.pesanan')->with('success', 'Pesanan berhasil dihapus!');
    }

    // ── PRODUK ──────────────────────────────────────────────
    public function produk()
    {
        $products = Produk::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function produkTambah()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.products.create', compact('kategoris'));
    }

    public function produkSimpan(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga'    => 'required|numeric|min:0',
            'gambar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $this->storeFile($request->file('gambar'), 'produk');
        }

        $galeriData = [];
        if ($request->hasFile('galeri')) {
            $descs = $request->input('galeri_desc', []);
            foreach ($request->file('galeri') as $i => $file) {
                $galeriData[] = [
                    'url'  => $this->storeFile($file, 'produk/galeri'),
                    'desc' => $descs[$i] ?? '',
                ];
            }
        }

        $ukuranChecked   = $request->input('ukuran', []);
        $ukuranCustom    = $request->input('ukuran_custom', '');
        $ukuranCustomArr = $ukuranCustom
            ? array_filter(array_map('trim', explode(',', $ukuranCustom)))
            : [];
        $ukuranFinal = array_values(array_unique(array_merge($ukuranChecked, $ukuranCustomArr)));

        $hargaPerUkuran = [];
        foreach ($request->input('harga_per_ukuran', []) as $uk => $harga) {
            if ($harga !== '' && $harga !== null) {
                $hargaPerUkuran[$uk] = (int) $harga;
            }
        }

        $slugAsli = Str::slug($request->nama);
        $slug     = $slugAsli;
        $counter  = 1;
        while (Produk::where('slug', $slug)->exists()) {
            $slug = $slugAsli . '-' . $counter;
            $counter++;
        }

        Produk::create([
            'nama'             => $request->nama,
            'slug'             => $slug,
            'kategori'         => $request->kategori,
            'harga'            => $request->harga,
            'harga_coret'      => $request->harga_coret ?? null,
            'deskripsi'        => $request->deskripsi ?? '',
            'stok'             => $request->stok ?? 0,
            'gambar'           => $gambarPath,
            'galeri'           => !empty($galeriData) ? json_encode($galeriData) : null,
            'ukuran'           => !empty($ukuranFinal) ? json_encode($ukuranFinal) : null,
            'harga_per_ukuran' => !empty($hargaPerUkuran) ? json_encode($hargaPerUkuran) : null,
            'is_active'        => $request->boolean('is_active', true),
            'is_best_seller'   => $request->boolean('is_best_seller', false),
        ]);

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function produkEdit($id)
    {
        $product   = Produk::findOrFail($id);
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.products.edit', compact('product', 'kategoris'));
    }

    public function produkUpdate(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga'    => 'required|numeric|min:0',
            'gambar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product    = Produk::findOrFail($id);
        $gambarPath = $product->gambar;

        if ($request->hasFile('gambar')) {
            $gambarPath = $this->storeFile($request->file('gambar'), 'produk');
        }

        $galeriData = [];
        $lamaUrls   = $request->input('galeri_lama_url', []);
        $lamaDescs  = $request->input('galeri_lama_desc', []);
        foreach ($lamaUrls as $i => $url) {
            $galeriData[] = ['url' => $url, 'desc' => $lamaDescs[$i] ?? ''];
        }

        if ($request->hasFile('galeri')) {
            $descs = $request->input('galeri_desc', []);
            foreach ($request->file('galeri') as $i => $file) {
                $galeriData[] = [
                    'url'  => $this->storeFile($file, 'produk/galeri'),
                    'desc' => $descs[$i] ?? '',
                ];
            }
        }

        $ukuranChecked   = $request->input('ukuran', []);
        $ukuranCustom    = $request->input('ukuran_custom', '');
        $ukuranCustomArr = $ukuranCustom
            ? array_filter(array_map('trim', explode(',', $ukuranCustom)))
            : [];
        $ukuranFinal = array_values(array_unique(array_merge($ukuranChecked, $ukuranCustomArr)));

        $hargaPerUkuran = [];
        foreach ($request->input('harga_per_ukuran', []) as $uk => $harga) {
            if ($harga !== '' && $harga !== null) {
                $hargaPerUkuran[$uk] = (int) $harga;
            }
        }

        $product->update([
            'nama'             => $request->nama,
            'kategori'         => $request->kategori,
            'harga'            => $request->harga,
            'harga_coret'      => $request->harga_coret ?? null,
            'deskripsi'        => $request->deskripsi ?? '',
            'stok'             => $request->stok ?? $product->stok,
            'gambar'           => $gambarPath,
            'galeri'           => !empty($galeriData) ? json_encode($galeriData) : null,
            'ukuran'           => !empty($ukuranFinal) ? json_encode($ukuranFinal) : null,
            'harga_per_ukuran' => !empty($hargaPerUkuran) ? json_encode($hargaPerUkuran) : null,
            'is_active'        => $request->boolean('is_active', (bool) $product->is_active),
            'is_best_seller'   => $request->boolean('is_best_seller', (bool) $product->is_best_seller),
        ]);

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil diupdate!');
    }

    public function produkHapus($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect()->route('admin.produk')->with('success', 'Produk dihapus!');
    }

    // ── KATEGORI ────────────────────────────────────────────
    public function kategori()
    {
        $kategoris = Kategori::orderBy('nama')->get()->map(function ($kat) {
            $kat->jumlah_produk = Produk::where('kategori', $kat->slug)->count();
            return $kat;
        });
        return view('admin.kategori', compact('kategoris'));
    }

    public function kategoriSimpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $this->storeFile($request->file('foto'), 'kategori');
        }

        Kategori::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi ?? null,
            'foto'      => $fotoPath,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function kategoriEdit($id)
    {
        $edit      = Kategori::findOrFail($id);
        $kategoris = Kategori::orderBy('nama')->get()->map(function ($kat) {
            $kat->jumlah_produk = Produk::where('kategori', $kat->slug)->count();
            return $kat;
        });
        return view('admin.kategori', compact('kategoris', 'edit'));
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama,' . $id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $kat      = Kategori::findOrFail($id);
        $fotoPath = $kat->foto;

        if ($request->hasFile('foto')) {
            $fotoPath = $this->storeFile($request->file('foto'), 'kategori');
        }

        $kat->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi ?? null,
            'foto'      => $fotoPath,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diupdate!');
    }

    public function kategoriHapus($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('admin.kategori')->with('success', 'Kategori dihapus!');
    }

    // ── BEST SELLER ─────────────────────────────────────────
    public function bestSeller()
    {
        $semuaProduk = Produk::where('is_active', 1)->latest()->get();
        $bestSeller  = Produk::where('is_best_seller', 1)->where('is_active', 1)->get();
        return view('admin.best-seller', compact('semuaProduk', 'bestSeller'));
    }

    public function bestSellerToggle($id)
    {
        $product = Produk::findOrFail($id);
        $product->update(['is_best_seller' => !$product->is_best_seller]);
        $status = $product->is_best_seller ? 'ditambahkan ke' : 'dihapus dari';
        return redirect()->route('admin.best-seller')->with('success', "Produk berhasil {$status} Best Seller!");
    }

    // ── SETTINGS ────────────────────────────────────────────
    public function settings()
    {
        $settingsRaw = Setting::all();
        $settings    = [];
        foreach ($settingsRaw as $s) { $settings[$s->key] = $s->value; }
        return view('admin.settings-media', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $textFields = [
            'shop_name', 'shop_whatsapp', 'shop_address',
            'promo_title',  'promo_badge',  'promo_desc',
            'promo2_title', 'promo2_badge', 'promo2_desc',
            'promo3_title', 'promo3_badge', 'promo3_desc',
        ];
        foreach ($textFields as $field) {
            if ($request->has($field)) Setting::set($field, $request->input($field));
        }

        $imageFields = [
            'hero_image', 'promo_image', 'promo2_image',
            'promo3_image', 'about_image', 'voucher_image',
        ];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                Setting::set($field, $this->storeFile($request->file($field), 'settings'));
            }
        }

        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil disimpan!');
    }

    public function appearance()
    {
        $settingsRaw = Setting::all();
        $settings    = [];
        foreach ($settingsRaw as $s) { $settings[$s->key] = $s->value; }
        return view('admin.settings-appearance', compact('settings'));
    }

    public function appearanceUpdate(Request $request)
    {
        $validated = $request->validate([
            'primary_color'    => 'required|string|max:7',
            'secondary_color'  => 'required|string|max:7',
            'background_color' => 'required|string|max:7',
            'sidebar_color'    => 'required|string|max:7',
            'card_color'       => 'required|string|max:7',
        ]);
        foreach ($validated as $key => $value) Setting::set($key, $value);
        return redirect()->route('admin.settings.appearance')->with('success', 'Theme berhasil disimpan!');
    }

    // ── TESTIMONI ───────────────────────────────────────────
    public function testimoni()
    {
        $testimoni = Testimonial::latest()->get();
        return view('admin.testimoni', compact('testimoni'));
    }

    public function testimoniTambah(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ]);
        Testimonial::create([
            'name'    => $request->name,
            'email'   => $request->email ?? null,
            'kota'    => $request->kota ?? null,
            'produk'  => $request->produk ?? null,
            'rating'  => $request->rating ?? 5,
            'message' => $request->message,
            'status'  => $request->status ?? 'approved',
        ]);
        return redirect()->route('admin.testimoni')->with('success', 'Testimoni berhasil ditambahkan!');
    }

    public function testimoniEdit($id)
    {
        $edit      = Testimonial::findOrFail($id);
        $testimoni = Testimonial::latest()->get();
        return view('admin.testimoni', compact('testimoni', 'edit'));
    }

    public function testimoniUpdate(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ]);
        Testimonial::findOrFail($id)->update([
            'name'    => $request->name,
            'email'   => $request->email ?? null,
            'kota'    => $request->kota ?? null,
            'produk'  => $request->produk ?? null,
            'rating'  => $request->rating ?? 5,
            'message' => $request->message,
            'status'  => $request->status ?? 'approved',
        ]);
        return redirect()->route('admin.testimoni')->with('success', 'Testimoni berhasil diupdate!');
    }

    public function testimoniHapus($id)
    {
        Testimonial::findOrFail($id)->delete();
        return redirect()->route('admin.testimoni')->with('success', 'Testimoni dihapus!');
    }

    // ── KEUANGAN ────────────────────────────────────────────
    public function keuangan()
    {
        $transaksi      = Keuangan::latest()->get();
        $totalMasuk     = Keuangan::where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar    = Keuangan::where('jenis', 'keluar')->sum('jumlah');
        $transaksiCount = Keuangan::whereMonth('tanggal', now()->month)->count();

        $grafikLabel  = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $grafikMasuk  = array_fill(0, 12, 0);
        $grafikKeluar = array_fill(0, 12, 0);

        $grafik = Keuangan::whereYear('tanggal', now()->year)
            ->selectRaw('jenis, MONTH(tanggal) as bulan, SUM(jumlah) as total')
            ->groupBy('jenis', 'bulan')->get();

        foreach ($grafik as $item) {
            $idx = $item->bulan - 1;
            if ($item->jenis === 'masuk') $grafikMasuk[$idx] = $item->total;
            else $grafikKeluar[$idx] = $item->total;
        }

        return view('admin.keuangan', compact(
            'transaksi', 'totalMasuk', 'totalKeluar',
            'transaksiCount', 'grafikLabel', 'grafikMasuk', 'grafikKeluar'
        ));
    }

    public function keuanganTambah(Request $request)
    {
        $request->validate([
            'jenis'   => 'required|in:masuk,keluar',
            'jumlah'  => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);
        Keuangan::create([
            'jenis'      => $request->jenis,
            'jumlah'     => $request->jumlah,
            'kategori'   => $request->kategori ?? 'lainnya',
            'keterangan' => $request->keterangan ?? null,
            'tanggal'    => $request->tanggal,
        ]);
        return redirect()->route('admin.keuangan')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function keuanganHapus($id)
    {
        Keuangan::findOrFail($id)->delete();
        return redirect()->route('admin.keuangan')->with('success', 'Transaksi dihapus!');
    }

    // ── MANAJEMEN USER ──────────────────────────────────────
    public function users(Request $request)
    {
        $query = User::withCount('pesanan')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users      = $query->paginate(15);
        $totalUser  = User::where('role', 'user')->count();
        $totalAdmin = User::where('role', 'admin')->count();
        $userAktif  = User::where('updated_at', '>=', now()->subDays(30))->count();

        return view('admin.admin-users', compact('users', 'totalUser', 'totalAdmin', 'userAktif'));
    }

    public function userHapus($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        $nama = $user->name;
        $user->delete();
        return redirect()->route('admin.users')->with('success', "Akun {$nama} berhasil dihapus.");
    }

    public function userToggleRole($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa mengubah role akun sendiri!');
        }
        $newRole = $user->role === 'admin' ? 'user' : 'admin';
        $user->update(['role' => $newRole]);
        return redirect()->route('admin.users')->with('success', "Role {$user->name} diubah menjadi {$newRole}.");
    }
}