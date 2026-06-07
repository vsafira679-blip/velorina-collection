<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $produk->nama }} — Velorina Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{
            --cream:#F5EFE6;--cream2:#EDE4D8;--cream3:#E2D5C3;
            --white:#fff;--brown:#6B3F2A;--brown-dark:#3D2314;
            --gray:#9E8C7E;--border:#DDD0BC;--gold:#C6A96B;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--brown-dark);}

        /* NAVBAR */
        .navbar{position:sticky;top:0;z-index:100;background:rgba(245,239,230,.97);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:15px;font-weight:500;letter-spacing:2px;color:var(--brown-dark);text-decoration:none;}
        .nav-back{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--gray);text-decoration:none;display:flex;align-items:center;gap:6px;transition:color .2s;}
        .nav-back:hover{color:var(--brown-dark);}
        .nav-right{display:flex;align-items:center;gap:16px;}
        .nav-icon-link{width:38px;height:38px;border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;color:var(--brown-dark);transition:all .2s;position:relative;}
        .nav-icon-link:hover{background:var(--brown-dark);color:white;border-color:var(--brown-dark);}
        .nav-icon-link svg{width:17px;height:17px;stroke-width:1.75;}

        /* BREADCRUMB */
        .breadcrumb{padding:16px 60px;font-size:11px;color:var(--gray);}
        .breadcrumb a{color:var(--gray);text-decoration:none;transition:color .2s;}
        .breadcrumb a:hover{color:var(--brown-dark);}
        .breadcrumb span{margin:0 6px;opacity:.5;}

        /* MAIN LAYOUT */
        .detail-wrap{max-width:1200px;margin:0 auto;padding:0 60px 80px;}
        .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:start;}

        /* GALLERY */
        .gallery-main{border-radius:20px;overflow:hidden;aspect-ratio:3/4;background:var(--cream2);margin-bottom:12px;cursor:zoom-in;}
        .gallery-main img{width:100%;height:100%;object-fit:cover;object-position:top center;transition:transform .4s ease;}
        .gallery-main:hover img{transform:scale(1.04);}
        .gallery-thumbs{display:flex;gap:10px;flex-wrap:wrap;}
        .gallery-thumb{width:72px;height:88px;border-radius:10px;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:all .2s;flex-shrink:0;}
        .gallery-thumb.active{border-color:var(--brown-dark);}
        .gallery-thumb img{width:100%;height:100%;object-fit:cover;object-position:top;}
        .gallery-thumb:hover{border-color:var(--brown-light, #8B5E3C);}

        /* PRODUCT INFO */
        .prod-cat{font-size:9px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:10px;}
        .prod-name{font-family:'Playfair Display',serif;font-size:clamp(1.8rem,3vw,2.6rem);font-weight:400;color:var(--brown-dark);line-height:1.15;margin-bottom:12px;}
        .prod-stars{color:var(--gold);font-size:13px;margin-bottom:4px;}
        .prod-sold{font-size:11px;color:var(--gray);margin-bottom:20px;}
        .prod-price-wrap{display:flex;align-items:baseline;gap:12px;margin-bottom:24px;padding:18px 20px;background:var(--cream2);border-radius:14px;border:1px solid var(--border);}
        .prod-price{font-family:'Playfair Display',serif;font-size:28px;font-weight:500;color:var(--brown-dark);}
        .prod-price-old{font-size:14px;color:var(--gray);text-decoration:line-through;}
        .prod-discount{font-size:11px;font-weight:600;background:#c0392b;color:white;padding:3px 10px;border-radius:100px;}

        /* UKURAN */
        .section-label{font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--gray);margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;}
        .size-guide{font-size:10px;color:var(--brown);text-decoration:underline;cursor:pointer;font-weight:400;text-transform:none;letter-spacing:0;}
        .ukuran-wrap{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:24px;}
        .ukuran-btn{padding:9px 18px;border:1.5px solid var(--border);background:var(--white);color:var(--brown-dark);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:400;cursor:pointer;transition:all .2s;}
        .ukuran-btn:hover{border-color:var(--brown);color:var(--brown);}
        .ukuran-btn.active{background:var(--brown-dark);color:var(--cream);border-color:var(--brown-dark);}
        .ukuran-btn:disabled{opacity:.4;cursor:not-allowed;}
        .ukuran-none{font-size:12px;color:var(--gray);font-style:italic;}

        /* QTY */
        .qty-wrap{display:flex;align-items:center;gap:0;margin-bottom:28px;border:1.5px solid var(--border);border-radius:100px;width:fit-content;overflow:hidden;}
        .qty-btn{width:40px;height:40px;border:none;background:transparent;font-size:18px;cursor:pointer;color:var(--brown-dark);display:flex;align-items:center;justify-content:center;transition:background .2s;}
        .qty-btn:hover{background:var(--cream2);}
        .qty-num{min-width:40px;text-align:center;font-size:14px;font-weight:500;color:var(--brown-dark);}
        .stok-info{font-size:11px;color:var(--gray);margin-bottom:20px;}
        .stok-info span{color:var(--brown);font-weight:500;}

        /* ACTION BUTTONS */
        .action-btns{display:flex;flex-direction:column;gap:12px;margin-bottom:28px;}
        .btn-wa{display:flex;align-items:center;justify-content:center;gap:10px;padding:15px 28px;background:#25d366;color:white;border:none;border-radius:100px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;cursor:pointer;text-decoration:none;transition:opacity .2s;}
        .btn-wa:hover{opacity:.88;color:white;}
        .btn-cart-detail{display:flex;align-items:center;justify-content:center;gap:10px;padding:14px 28px;background:var(--brown-dark);color:var(--cream);border:1.5px solid var(--brown-dark);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all .2s;}
        .btn-cart-detail:hover{background:transparent;color:var(--brown-dark);}
        .btn-wishlist{display:flex;align-items:center;justify-content:center;gap:8px;padding:13px 28px;background:transparent;color:var(--brown-dark);border:1.5px solid var(--border);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:400;cursor:pointer;transition:all .2s;}
        .btn-wishlist:hover{border-color:var(--brown);color:var(--brown);}

        /* DESKRIPSI & INFO */
        .prod-tabs{display:flex;gap:0;border-bottom:1px solid var(--border);margin-bottom:20px;}
        .prod-tab{padding:10px 20px;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;color:var(--gray);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;transition:all .2s;}
        .prod-tab.active{color:var(--brown-dark);border-color:var(--brown-dark);}
        .prod-tab-content{display:none;font-size:13px;color:var(--gray);line-height:1.9;}
        .prod-tab-content.active{display:block;}
        .prod-info-list{list-style:none;display:flex;flex-direction:column;gap:8px;}
        .prod-info-list li{display:flex;gap:12px;font-size:13px;}
        .prod-info-list li span:first-child{color:var(--gray);min-width:100px;font-size:11px;text-transform:uppercase;letter-spacing:1px;}
        .prod-info-list li span:last-child{color:var(--brown-dark);font-weight:400;}

        /* RELATED */
        .related-section{max-width:1200px;margin:0 auto;padding:0 60px 80px;}
        .related-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:24px;}
        .rel-card{background:white;border-radius:14px;overflow:hidden;cursor:pointer;border:1px solid var(--border);transition:all .3s;}
        .rel-card:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(107,63,42,.1);}
        .rel-img{aspect-ratio:3/4;overflow:hidden;background:var(--cream2);}
        .rel-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s;}
        .rel-card:hover .rel-img img{transform:scale(1.05);}
        .rel-info{padding:14px;}
        .rel-cat{font-size:8px;color:var(--gray);letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;}
        .rel-name{font-family:'Playfair Display',serif;font-size:14px;color:var(--brown-dark);margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .rel-price{font-size:13px;font-weight:600;color:var(--brown-dark);}

        /* TOAST */
        .toast{position:fixed;bottom:28px;right:28px;background:var(--brown-dark);color:var(--cream);padding:14px 22px;border-radius:14px;font-size:12px;font-weight:500;z-index:9999;display:none;align-items:center;gap:10px;box-shadow:0 8px 28px rgba(0,0,0,.2);}
        .toast.show{display:flex;animation:slideUp .3s ease;}
        @keyframes slideUp{from{transform:translateY(20px);opacity:0}to{transform:translateY(0);opacity:1}}

        @media(max-width:900px){
            .navbar,.breadcrumb,.detail-wrap,.related-section{padding-left:24px;padding-right:24px;}
            .detail-grid{grid-template-columns:1fr;gap:36px;}
            .related-grid{grid-template-columns:repeat(2,1fr);}
        }
        @media(max-width:480px){
            .navbar{padding:0 16px;}.breadcrumb{padding:12px 16px;}
            .detail-wrap{padding:0 16px 60px;}.related-section{padding:0 16px 60px;}
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">Velorina Collection</a>
    <a href="{{ route('home') }}" class="nav-back">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
        Kembali
    </a>
    <div class="nav-right">
        <a href="{{ route('cart') }}" class="nav-icon-link" style="position:relative;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            @auth
            <span id="cartBadge" style="position:absolute;top:-4px;right:-4px;background:var(--brown-dark);color:var(--cream);font-size:8px;min-width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;padding:0 3px;">0</span>
            @endauth
        </a>
    </div>
</nav>

{{-- BREADCRUMB --}}
<div class="breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <span>›</span>
    <a href="{{ route('home') }}#katalog">Katalog</a>
    <span>›</span>
    {{ $produk->nama }}
</div>

{{-- DETAIL --}}
<div class="detail-wrap">
    <div class="detail-grid">

        {{-- GALLERY KIRI --}}
        <div>
            <div class="gallery-main" id="mainImgWrap">
                <img id="mainImg"
                     src="{{ $produk->gambar ?? 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600&h=800&fit=crop' }}"
                     alt="{{ $produk->nama }}"
                     onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600&h=800&fit=crop'">
            </div>

            {{-- THUMBNAILS --}}
            @php
                $galeri = $produk->galeri ? json_decode($produk->galeri, true) : [];
                $allImgs = array_merge(
                    [['url' => $produk->gambar, 'desc' => $produk->nama]],
                    $galeri ?? []
                );
            @endphp
            @if(count($allImgs) > 1)
            <div class="gallery-thumbs">
                @foreach($allImgs as $i => $img)
                <div class="gallery-thumb {{ $i === 0 ? 'active' : '' }}"
                     onclick="switchImg(this, '{{ $img['url'] ?? '' }}')">
                    <img src="{{ $img['url'] ?? 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=150&h=200&fit=crop' }}"
                         alt="{{ $img['desc'] ?? '' }}"
                         onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=150&h=200&fit=crop'">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- INFO KANAN --}}
        <div>
            <div class="prod-cat">{{ ucfirst(str_replace('-', ' ', $produk->kategori)) }}</div>
            <h1 class="prod-name">{{ $produk->nama }}</h1>
            <div class="prod-stars">★★★★★</div>
            <div class="prod-sold">Terjual {{ $produk->terjual ?? 0 }}+ item</div>

            {{-- HARGA --}}
            <div class="prod-price-wrap">
                <div class="prod-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                @if($produk->harga_coret)
                    <div class="prod-price-old">Rp {{ number_format($produk->harga_coret, 0, ',', '.') }}</div>
                    @php $diskon = round((($produk->harga_coret - $produk->harga) / $produk->harga_coret) * 100); @endphp
                    <div class="prod-discount">-{{ $diskon }}%</div>
                @endif
            </div>

            {{-- UKURAN --}}
            @php
                $ukuranList = [];
                if ($produk->ukuran) {
                    $decoded = json_decode($produk->ukuran, true);
                    $ukuranList = is_array($decoded) ? $decoded : [];
                }
            @endphp

            @if(!empty($ukuranList))
            <div style="margin-bottom:20px;">
                <div class="section-label">
                    Pilih Ukuran
                    <span class="size-guide" onclick="toggleSizeGuide()">Panduan Ukuran</span>
                </div>
                <div class="ukuran-wrap" id="ukuranWrap">
                    @foreach($ukuranList as $uk)
                    <button type="button"
                            class="ukuran-btn"
                            onclick="pilihUkuran(this, '{{ $uk }}')">
                        {{ $uk }}
                    </button>
                    @endforeach
                </div>
                <input type="hidden" id="selectedUkuran" value="">

                {{-- SIZE GUIDE (tersembunyi) --}}
                <div id="sizeGuide" style="display:none;margin-top:12px;padding:16px;background:var(--cream2);border-radius:12px;border:1px solid var(--border);">
                    <div style="font-size:11px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--gray);margin-bottom:10px;">Panduan Ukuran</div>
                    <table style="width:100%;font-size:12px;border-collapse:collapse;">
                        <thead>
                            <tr style="background:var(--cream3);">
                                <th style="padding:8px 12px;text-align:left;border-radius:6px 0 0 6px;">Ukuran</th>
                                <th style="padding:8px 12px;text-align:center;">Lingkar Dada</th>
                                <th style="padding:8px 12px;text-align:center;">Lingkar Pinggang</th>
                                <th style="padding:8px 12px;text-align:center;border-radius:0 6px 6px 0;">Panjang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td style="padding:7px 12px;color:var(--brown-dark);font-weight:500;">S</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">84–88 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">68–72 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">130 cm</td></tr>
                            <tr style="background:var(--cream);"><td style="padding:7px 12px;color:var(--brown-dark);font-weight:500;">M</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">88–92 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">72–76 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">132 cm</td></tr>
                            <tr><td style="padding:7px 12px;color:var(--brown-dark);font-weight:500;">L</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">92–96 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">76–80 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">134 cm</td></tr>
                            <tr style="background:var(--cream);"><td style="padding:7px 12px;color:var(--brown-dark);font-weight:500;">XL</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">96–102 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">80–86 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">136 cm</td></tr>
                            <tr><td style="padding:7px 12px;color:var(--brown-dark);font-weight:500;">XXL</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">102–108 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">86–92 cm</td><td style="padding:7px 12px;text-align:center;color:var(--gray);">138 cm</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div style="margin-bottom:20px;">
                <div class="section-label">Ukuran</div>
                <p class="ukuran-none">Ukuran belum diatur — hubungi kami via WhatsApp</p>
            </div>
            @endif

            {{-- QTY --}}
            <div class="section-label" style="margin-bottom:10px;">Jumlah</div>
            <div style="display:flex;align-items:center;gap:20px;margin-bottom:8px;">
                <div class="qty-wrap">
                    <button class="qty-btn" onclick="changeQty(-1)">−</button>
                    <div class="qty-num" id="qtyNum">1</div>
                    <button class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                <div class="stok-info">Stok: <span>{{ $produk->stok ?? 0 }} tersedia</span></div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div style="display:flex;gap:12px;margin-top:20px;margin-bottom:28px;">
                {{-- Beli Sekarang → ke checkout --}}
                <a id="checkoutBtn" href="{{ route('checkout.now', $produk->slug) }}"
                   onclick="return setCheckoutParams(this)"
                   style="flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:15px 20px;background:var(--brown-dark);color:var(--cream);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;text-decoration:none;transition:opacity .2s;">
                    Beli Sekarang
                </a>
                {{-- Icon Keranjang --}}
                <button onclick="addToCartDetail()"
                        id="cartBtn"
                        title="Masukkan Keranjang"
                        style="width:52px;height:52px;border:1.5px solid var(--border);background:white;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all .2s;">
                    <svg width="18" height="18" fill="none" stroke="var(--brown-dark)" stroke-width="1.75" viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </button>
            </div>

            {{-- TABS DESKRIPSI --}}
            <div class="prod-tabs">
                <div class="prod-tab active" onclick="switchTab('deskripsi')">Deskripsi</div>
                <div class="prod-tab" onclick="switchTab('info')">Info Produk</div>
                <div class="prod-tab" onclick="switchTab('pengiriman')">Pengiriman</div>
            </div>

            <div id="tab-deskripsi" class="prod-tab-content active">
                {{ $produk->deskripsi ?? 'Produk fashion muslimah premium dari Velorina Collection. Dibuat dengan bahan berkualitas tinggi, nyaman dipakai seharian.' }}
            </div>

            <div id="tab-info" class="prod-tab-content">
                <ul class="prod-info-list">
                    <li><span>Kategori</span><span>{{ ucfirst(str_replace('-', ' ', $produk->kategori)) }}</span></li>
                    <li><span>Stok</span><span>{{ $produk->stok ?? 0 }} pcs</span></li>
                    @if(!empty($ukuranList))
                    <li><span>Ukuran</span><span>{{ implode(', ', $ukuranList) }}</span></li>
                    @endif
                    <li><span>Material</span><span>Premium — lihat deskripsi</span></li>
                    <li><span>Kondisi</span><span>Baru</span></li>
                    <li><span>SKU</span><span>VEL-{{ strtoupper(substr($produk->slug, 0, 8)) }}</span></li>
                </ul>
            </div>

            <div id="tab-pengiriman" class="prod-tab-content">
                <ul class="prod-info-list">
                    <li><span>Pengiriman</span><span>Seluruh Indonesia</span></li>
                    <li><span>Ongkir</span><span style="color:#25d366;font-weight:500;">Gratis Ongkir (min. order tertentu)</span></li>
                    <li><span>Estimasi</span><span>2–5 hari kerja</span></li>
                    <li><span>Ekspedisi</span><span>JNE, J&T, SiCepat, Pos Indonesia</span></li>
                    <li><span>Order</span><span>Via WhatsApp atau langsung</span></li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- PRODUK TERKAIT --}}
@if(isset($related) && $related->count() > 0)
<div class="related-section">
    <div style="text-align:center;margin-bottom:8px;">
        <div style="font-size:9px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--gold);">Produk Lain</div>
        <div style="font-family:'Playfair Display',serif;font-size:22px;color:var(--brown-dark);">Mungkin Kamu Suka</div>
    </div>
    <div class="related-grid">
        @foreach($related->take(4) as $r)
        <div class="rel-card" onclick="window.location='{{ route('produk.detail', $r->slug) }}'">
            <div class="rel-img">
                <img src="{{ $r->gambar ?? 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=300&h=400&fit=crop' }}"
                     alt="{{ $r->nama }}"
                     onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=300&h=400&fit=crop'">
            </div>
            <div class="rel-info">
                <div class="rel-cat">{{ ucfirst($r->kategori) }}</div>
                <div class="rel-name">{{ $r->nama }}</div>
                <div class="rel-price">Rp {{ number_format($r->harga, 0, ',', '.') }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- TOAST NOTIFICATION --}}
<div class="toast" id="toast">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMsg">Berhasil ditambahkan!</span>
</div>

<script>
// ── DATA ──
const produkNama  = @json($produk->nama);
const produkHarga = {{ $produk->harga }};
const produkSlug  = @json($produk->slug);
const waNumber    = '6281221289047';
const stokMax     = {{ $produk->stok ?? 99 }};

// ── GALLERY ──
function switchImg(thumb, url) {
    if (!url) return;
    document.getElementById('mainImg').src = url;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

// ── UKURAN ──
let selectedUkuran = '';

function pilihUkuran(btn, val) {
    document.querySelectorAll('.ukuran-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    selectedUkuran = val;
    document.getElementById('selectedUkuran').value = val;
    updateWALink();
}

// ── SIZE GUIDE ──
function toggleSizeGuide() {
    const el = document.getElementById('sizeGuide');
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

// ── QTY ──
let qty = 1;
function changeQty(delta) {
    qty = Math.max(1, Math.min(stokMax, qty + delta));
    document.getElementById('qtyNum').textContent = qty;
    updateWALink();
}

// ── WA LINK ──
function updateWALink() {
    const hargaFormat = new Intl.NumberFormat('id-ID').format(produkHarga * qty);
    const ukuranText  = selectedUkuran ? `Ukuran: ${selectedUkuran}\n` : '';
    const msg = `Halo Velorina Collection! 🌸\n\nSaya ingin memesan:\n\n*${produkNama}*\n${ukuranText}Jumlah: ${qty} pcs\nHarga: Rp ${hargaFormat}\nLink: ${window.location.href}\n\nMohon info ketersediaan stok dan total pembayaran. Terima kasih! 🙏`;
    document.getElementById('waBtn').href = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
}

function checkUkuranWA() {
    @if(!empty($ukuranList))
    if (!selectedUkuran) {
        showToast('⚠️ Pilih ukuran dulu ya!', true);
        return false;
    }
    @endif
    return true;
}

// ── BELI SEKARANG → checkout ──
function setCheckoutParams(link) {
    @if(!empty($ukuranList))
    if (!selectedUkuran) {
        showToast('⚠️ Pilih ukuran dulu ya!', true);
        return false;
    }
    @endif
    // Simpan ke session via URL param
    const url = new URL(link.href);
    url.searchParams.set('ukuran', selectedUkuran);
    url.searchParams.set('qty', qty);
    link.href = url.toString();
    return true;
}

// ── ADD TO CART (icon) ──
function addToCartDetail() {
    @if(!Auth::check())
        window.location = '{{ route("login") }}';
        return;
    @endif
    @if(!empty($ukuranList))
    if (!selectedUkuran) {
        showToast('⚠️ Pilih ukuran dulu ya!', true);
        return;
    }
    @endif

    const btn = document.getElementById('cartBtn');
    btn.disabled = true;
    btn.style.background = '#f0faf2';

    fetch(`/cart/add/${produkSlug}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ ukuran: selectedUkuran, qty: qty })
    })
    .then(r => r.json())
    .then(d => {
        if (d.redirect) { window.location = d.redirect; return; }
        // Update badge
        const badge = document.getElementById('cartBadge');
        if (badge) badge.textContent = d.count > 0 ? d.count : '0';
        // Feedback icon
        btn.innerHTML = `<svg width="18" height="18" fill="none" stroke="#25d366" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`;
        setTimeout(() => {
            btn.disabled = false;
            btn.style.background = 'white';
            btn.innerHTML = `<svg width="18" height="18" fill="none" stroke="var(--brown-dark)" stroke-width="1.75" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>`;
        }, 2000);
    })
    .catch(() => { btn.disabled = false; btn.style.background = 'white'; });
}
    });
}

// ── TOAST ──
function showToast(msg, isError = false) {
    const toast = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    toast.style.background = isError ? '#c0392b' : 'var(--brown-dark)';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// ── TABS ──
function switchTab(name) {
    document.querySelectorAll('.prod-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.prod-tab-content').forEach(t => t.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById('tab-' + name).classList.add('active');
}

// Init WA link
updateWALink();

// Cart count
@auth
fetch('{{ route("cart.count") }}')
    .then(r => r.json())
    .then(d => {
        const el = document.getElementById('cartBadge');
        if (el) el.textContent = d.count > 0 ? d.count : '0';
    });
@endauth
</script>

</body>
</html>