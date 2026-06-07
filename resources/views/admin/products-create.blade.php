<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama }} - Velorina</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:#F9EFDD;color:#2C2C2C}

        .navbar{position:sticky;top:0;z-index:1000;background:rgba(253,248,240,.97);backdrop-filter:blur(18px);border-bottom:1px solid #E8DDD0;padding:0 5%;height:70px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{font-size:15px;font-weight:500;letter-spacing:5px;text-transform:uppercase;color:#2C2C2C;text-decoration:none;display:flex;flex-direction:column;line-height:1;gap:2px;align-items:center;}
        .back-btn{background:#E8DDD0;padding:8px 20px;border-radius:40px;text-decoration:none;color:#2C2C2C;font-size:12px;font-weight:500;display:flex;align-items:center;gap:8px;}

        .detail-container{max-width:1200px;margin:40px auto;padding:0 20px;}
        .detail-wrapper{display:grid;grid-template-columns:1fr 1fr;gap:50px;background:white;border-radius:24px;overflow:hidden;border:1px solid #E8DDD0;}

        /* Kolom kiri: gambar */
        .detail-image-col{background:#FDF2E3;padding:30px;display:flex;flex-direction:column;gap:16px;}
        .main-image-wrap{display:flex;align-items:center;justify-content:center;flex:1;min-height:300px;}
        .main-image-wrap img{max-width:100%;max-height:420px;object-fit:contain;border-radius:14px;transition:opacity 0.2s;}

        /* Thumbnail galeri */
        .galeri-thumbs{display:flex;gap:10px;flex-wrap:wrap;}
        .thumb-item{width:64px;height:80px;border-radius:8px;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:border-color 0.2s;flex-shrink:0;}
        .thumb-item.active{border-color:#C6A15B;}
        .thumb-item img{width:100%;height:100%;object-fit:cover;}

        /* Kolom kanan: info */
        .detail-info{padding:40px 40px 40px 0;}
        .product-cat{font-size:11px;color:#8B8B8B;letter-spacing:2px;text-transform:uppercase;margin-bottom:8px;}
        .product-name{font-size:30px;font-weight:300;margin-bottom:12px;line-height:1.3;}
        .price-wrapper{display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap;}
        .price-current{font-size:30px;font-weight:600;color:#2C2C2C;}
        .price-old{font-size:18px;color:#8B8B8B;text-decoration:line-through;}
        .discount-badge{background:#F3E5D8;color:#A67B5B;padding:4px 12px;border-radius:30px;font-size:12px;}

        .section{margin-bottom:22px;}
        .section-title{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;color:#5A4A3A;margin-bottom:10px;display:block;}

        /* Warna dari galeri */
        .color-grid{display:flex;gap:10px;flex-wrap:wrap;}
        .color-item{display:flex;flex-direction:column;align-items:center;gap:5px;cursor:pointer;}
        .color-thumb{width:52px;height:64px;border-radius:8px;overflow:hidden;border:2px solid #E8DDD0;transition:border-color 0.2s;}
        .color-thumb img{width:100%;height:100%;object-fit:cover;}
        .color-thumb.selected{border-color:#C6A15B;}
        .color-label{font-size:10px;color:#8B8B8B;text-align:center;max-width:60px;}
        .color-label.selected{color:#C6A15B;font-weight:500;}

        /* Ukuran */
        .size-grid{display:flex;gap:10px;flex-wrap:wrap;}
        .size-btn{padding:8px 20px;border:1px solid #E8DDD0;background:white;border-radius:40px;cursor:pointer;font-size:14px;transition:all 0.2s;font-family:inherit;}
        .size-btn.selected{background:#F5EDE0;border-color:#C6A15B;}

        /* Qty */
        .qty-wrapper{display:flex;align-items:center;gap:0;border:1px solid #E8DDD0;width:fit-content;border-radius:40px;overflow:hidden;}
        .qty-btn{padding:10px 20px;background:none;border:none;cursor:pointer;font-size:18px;font-family:inherit;}
        .qty-btn:hover{background:#F5EDE0;}
        .qty-number{min-width:50px;text-align:center;font-size:16px;font-weight:500;}

        .note-input{width:100%;padding:12px;border:1px solid #E8DDD0;border-radius:12px;margin-top:4px;background:#FDF8F0;font-family:inherit;resize:vertical;font-size:14px;}
        .btn-wa{width:100%;padding:16px;background:#2C2C2C;color:white;border:none;border-radius:100px;font-size:14px;font-weight:600;cursor:pointer;margin-top:20px;display:flex;align-items:center;justify-content:center;gap:8px;transition:background 0.2s;}
        .btn-wa:hover{background:#C6A15B;}

        /* Deskripsi */
        .deskripsi-box{margin-top:32px;background:white;border-radius:20px;padding:28px 32px;border:1px solid #E8DDD0;}
        .deskripsi-box h3{font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;color:#5A4A3A;}
        .deskripsi-box p{font-size:14px;line-height:1.8;color:#555;}

        .footer{background:#2C2C2C;color:#FDF8F0;padding:40px 5%;text-align:center;margin-top:60px;}

        @media (max-width: 768px){
            .detail-wrapper{grid-template-columns:1fr;}
            .detail-info{padding:0 24px 32px;}
            .detail-image-col{padding:24px;}
            .product-name{font-size:24px;}
            .price-current{font-size:26px;}
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="/" class="nav-logo"><span>Velorina</span><span>_Collection</span></a>
    <a href="/" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
</nav>

<div class="detail-container">
    <div class="detail-wrapper">

        {{-- Kolom Gambar --}}
        <div class="detail-image-col">
            <div class="main-image-wrap">
                <img id="mainImage"
                     src="{{ $produk->gambar ?? 'https://via.placeholder.com/500' }}"
                     alt="{{ $produk->nama }}">
            </div>

            @php
                $galeri = [];
                if ($produk->galeri) {
                    $raw = is_array($produk->galeri) ? $produk->galeri : json_decode($produk->galeri, true);
                    if ($raw) {
                        foreach ($raw as $g) {
                            if (is_array($g)) {
                                $galeri[] = $g;
                            } else {
                                $galeri[] = ['url' => $g, 'desc' => ''];
                            }
                        }
                    }
                }
            @endphp

            @if($produk->gambar || count($galeri) > 0)
            <div class="galeri-thumbs">
                @if($produk->gambar)
                <div class="thumb-item active" onclick="gantiGambar('{{ $produk->gambar }}', this)">
                    <img src="{{ $produk->gambar }}" alt="Utama">
                </div>
                @endif
                @foreach($galeri as $g)
                <div class="thumb-item" onclick="gantiGambar('{{ $g['url'] }}', this)">
                    <img src="{{ $g['url'] }}" alt="{{ $g['desc'] ?? '' }}">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Kolom Info --}}
        <div class="detail-info">
            <div class="product-cat">{{ $produk->kategori }}</div>
            <h1 class="product-name">{{ $produk->nama }}</h1>

            <div class="price-wrapper">
                <span class="price-current">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                @if($produk->harga_coret)
                    <span class="price-old">Rp {{ number_format($produk->harga_coret, 0, ',', '.') }}</span>
                    <span class="discount-badge">-{{ round((($produk->harga_coret - $produk->harga) / $produk->harga_coret) * 100) }}%</span>
                @endif
            </div>

            {{-- Warna dari Galeri --}}
            @if(count($galeri) > 0)
            <div class="section">
                <span class="section-title">Warna / Varian</span>
                <div class="color-grid" id="colorGrid">
                    {{-- Gambar utama sebagai pilihan pertama --}}
                    @if($produk->gambar)
                    <div class="color-item" onclick="pilihWarna('{{ $produk->gambar }}', 'Utama', this)">
                        <div class="color-thumb selected">
                            <img src="{{ $produk->gambar }}" alt="Utama">
                        </div>
                        <span class="color-label selected">Utama</span>
                    </div>
                    @endif
                    @foreach($galeri as $g)
                    <div class="color-item" onclick="pilihWarna('{{ $g['url'] }}', '{{ $g['desc'] ?? '' }}', this)">
                        <div class="color-thumb">
                            <img src="{{ $g['url'] }}" alt="{{ $g['desc'] ?? '' }}">
                        </div>
                        <span class="color-label">{{ $g['desc'] ?: 'Varian' }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Ukuran --}}
            <div class="section">
                <span class="section-title">Ukuran</span>
                <div class="size-grid" id="sizeGrid">
                    @foreach(['S','M','L','XL','XXL'] as $s)
                    <button class="size-btn {{ $s === 'M' ? 'selected' : '' }}"
                            onclick="pilihUkuran('{{ $s }}', this)">{{ $s }}</button>
                    @endforeach
                </div>
            </div>

            {{-- Jumlah --}}
            <div class="section">
                <span class="section-title">Jumlah</span>
                <div class="qty-wrapper">
                    <button class="qty-btn" onclick="decrementQty()">−</button>
                    <span class="qty-number" id="qtyNumber">1</span>
                    <button class="qty-btn" onclick="incrementQty()">+</button>
                </div>
            </div>

            <div class="section">
                <span class="section-title">Catatan</span>
                <textarea id="orderNote" class="note-input" rows="2"
                          placeholder="Catatan pesanan (opsional)..."></textarea>
            </div>

            <button class="btn-wa" onclick="sendToWhatsApp()">
                <i class="fab fa-whatsapp"></i> Pesan Sekarang via WhatsApp
            </button>
        </div>
    </div>

    {{-- Deskripsi --}}
    @if($produk->deskripsi)
    <div class="deskripsi-box">
        <h3>Deskripsi Produk</h3>
        <p>{{ $produk->deskripsi }}</p>
    </div>
    @endif
</div>

<footer class="footer">
    <p>© 2024 Velorina Collection — Butik Fashion Muslimah</p>
    <p style="font-size:11px;margin-top:8px;">WA: 0812-2128-9047</p>
</footer>

<script>
let selectedColor = 'Utama';
let selectedSize  = 'M';
let currentQty    = 1;

function gantiGambar(url, el) {
    document.getElementById('mainImage').src = url;
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    if (el) el.classList.add('active');
}

function pilihWarna(url, nama, el) {
    selectedColor = nama || 'Utama';
    gantiGambar(url, null);

    // Sync thumbnail
    const thumbs = document.querySelectorAll('.thumb-item');
    thumbs.forEach(t => {
        if (t.querySelector('img').src === url || t.querySelector('img').src.endsWith(url)) {
            t.classList.add('active');
        } else {
            t.classList.remove('active');
        }
    });

    // Update style color grid
    document.querySelectorAll('.color-item').forEach(item => {
        item.querySelector('.color-thumb').classList.remove('selected');
        item.querySelector('.color-label').classList.remove('selected');
    });
    el.querySelector('.color-thumb').classList.add('selected');
    el.querySelector('.color-label').classList.add('selected');
}

function pilihUkuran(size, el) {
    selectedSize = size;
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
    el.classList.add('selected');
}

function incrementQty() {
    if (currentQty < 99) { currentQty++; document.getElementById('qtyNumber').innerText = currentQty; }
}
function decrementQty() {
    if (currentQty > 1) { currentQty--; document.getElementById('qtyNumber').innerText = currentQty; }
}

function sendToWhatsApp() {
    const note     = document.getElementById('orderNote').value;
    const harga    = {{ $produk->harga }};
    const subtotal = harga * currentQty;
    const fmt      = n => 'Rp ' + n.toLocaleString('id-ID');

    let msg = `Halo Velorina Collection, saya ingin memesan:%0A%0A`;
    msg += `Nama Produk : {{ addslashes($produk->nama) }}%0A`;
    msg += `Warna/Varian: ${selectedColor}%0A`;
    msg += `Ukuran      : ${selectedSize}%0A`;
    msg += `Jumlah      : ${currentQty}%0A`;
    msg += `Harga Satuan: ${fmt(harga)}%0A`;
    msg += `Subtotal    : ${fmt(subtotal)}%0A`;
    if (note) msg += `Catatan     : ${note}%0A`;
    msg += `%0AMohon info ketersediaan stok dan total pembayaran. Terima kasih!`;

    window.open(`https://wa.me/6281221289047?text=${msg}`, '_blank');
}
</script>
</body>
</html>