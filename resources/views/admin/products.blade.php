<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $produk->nama }} — Velorina Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        :root{--cream:#F5F0E8;--cream2:#EDE6D8;--cream3:#E0D5C2;--white:#fff;--black:#2C2416;--brown:#6B4C2A;--gray:#8B7E6E;--border:#DDD5C5;--gold:#C6A15B;--pink:#FAF3EC;}
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--black);font-weight:300;}
        .navbar{position:sticky;top:0;z-index:1000;background:rgba(245,240,232,.97);backdrop-filter:blur(18px);border-bottom:1px solid var(--border);padding:0 48px;height:68px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;letter-spacing:3px;text-transform:uppercase;color:var(--black);text-decoration:none;position:absolute;left:50%;transform:translateX(-50%);}
        .nav-left,.nav-right{display:flex;align-items:center;gap:12px;}
        .back-btn{display:inline-flex;align-items:center;gap:8px;border:1.5px solid var(--border);color:var(--black);padding:8px 20px;border-radius:40px;text-decoration:none;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;transition:all .2s;background:white;}
        .back-btn:hover{background:var(--black);color:white;border-color:var(--black);}
        .nav-icon-link{width:38px;height:38px;border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;color:var(--black);transition:all .2s;position:relative;}
        .nav-icon-link:hover{background:var(--black);color:white;border-color:var(--black);}
        .nav-icon-link svg{width:17px;height:17px;stroke-width:1.75;}
        .breadcrumb{max-width:1240px;margin:24px auto 0;padding:0 40px;display:flex;align-items:center;gap:8px;font-size:11px;color:var(--gray);}
        .breadcrumb a{color:var(--gray);text-decoration:none;transition:color .2s;}
        .breadcrumb a:hover{color:var(--black);}
        .breadcrumb span{opacity:.4;}
        .detail-page{max-width:1240px;margin:28px auto 80px;padding:0 40px;}
        .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start;}
        .gallery-col{position:sticky;top:88px;}
        .main-photo-wrap{position:relative;background:var(--cream2);border-radius:24px;overflow:hidden;aspect-ratio:4/5;margin-bottom:14px;cursor:zoom-in;}
        .main-photo-wrap img{width:100%;height:100%;object-fit:cover;object-position:top;display:block;transition:transform .5s;}
        .main-photo-wrap:hover img{transform:scale(1.03);}
        .photo-badge{position:absolute;top:16px;left:16px;background:rgba(44,36,22,.85);backdrop-filter:blur(4px);color:white;font-size:8px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;padding:5px 14px;border-radius:30px;}
        .photo-badge.sale{background:#a83232;}
        .zoom-hint{position:absolute;bottom:16px;right:16px;background:rgba(255,255,255,.75);backdrop-filter:blur(8px);border-radius:30px;padding:6px 14px;font-size:10px;color:var(--black);opacity:0;transition:opacity .3s;}
        .main-photo-wrap:hover .zoom-hint{opacity:1;}
        .thumb-strip{display:flex;gap:10px;overflow-x:auto;scrollbar-width:none;padding-bottom:2px;}
        .thumb-strip::-webkit-scrollbar{display:none;}
        .thumb-item{flex:0 0 72px;height:88px;border-radius:12px;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:all .25s;background:var(--cream2);}
        .thumb-item img{width:100%;height:100%;object-fit:cover;object-position:top;display:block;}
        .thumb-item.active{border-color:var(--gold);}
        .thumb-item:hover{border-color:var(--cream3);}
        .prod-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:10px;display:flex;align-items:center;gap:10px;}
        .prod-eyebrow::before{content:'';display:block;width:22px;height:1px;background:var(--gold);}
        .prod-name{font-family:'Playfair Display',serif;font-size:clamp(1.7rem,3vw,2.6rem);font-weight:400;line-height:1.1;color:var(--black);margin-bottom:18px;}
        .price-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border);}
        .price-now{font-family:'Playfair Display',serif;font-size:2rem;font-weight:400;color:var(--black);}
        .price-old{font-size:14px;color:var(--gray);text-decoration:line-through;}
        .disc-badge{background:var(--cream2);color:var(--brown);font-size:10px;font-weight:600;letter-spacing:1px;padding:4px 12px;border-radius:30px;border:1px solid var(--cream3);}
        .opt-label{font-size:9px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:var(--gray);margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;}
        .opt-label em{font-size:11px;font-weight:400;color:var(--black);letter-spacing:0;font-style:normal;}
        .opt-section{margin-bottom:24px;}
        .color-grid{display:flex;gap:10px;flex-wrap:wrap;}
        .color-item{display:flex;flex-direction:column;align-items:center;gap:6px;cursor:pointer;}
        .color-thumb{width:52px;height:64px;border-radius:10px;overflow:hidden;border:2px solid transparent;transition:all .25s;}
        .color-thumb img{width:100%;height:100%;object-fit:cover;object-position:top;}
        .color-item.active .color-thumb{border-color:var(--gold);box-shadow:0 0 0 2px white,0 0 0 4px var(--gold);}
        .color-item.active .color-label{color:var(--gold);font-weight:500;}
        .color-label{font-size:9px;color:var(--gray);text-align:center;line-height:1.3;max-width:60px;}
        .size-grid{display:flex;gap:8px;flex-wrap:wrap;}
        .size-btn{min-width:48px;padding:9px 16px;border:1.5px solid var(--border);background:white;border-radius:40px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:400;color:var(--black);transition:all .2s;text-align:center;line-height:1.3;}
        .size-btn:hover{border-color:var(--black);}
        .size-btn.active{background:var(--black);border-color:var(--black);color:white;}
        .size-price-tag{display:block;font-size:9px;color:var(--gold);margin-top:2px;}
        .size-btn.active .size-price-tag{color:rgba(255,255,255,.7);}
        .qty-row{display:flex;align-items:center;gap:0;border:1.5px solid var(--border);width:fit-content;border-radius:40px;background:white;overflow:hidden;}
        .qty-btn{width:44px;height:44px;background:none;border:none;cursor:pointer;font-size:18px;color:var(--black);display:flex;align-items:center;justify-content:center;transition:background .2s;}
        .qty-btn:hover{background:var(--cream2);}
        .qty-num{min-width:44px;text-align:center;font-size:14px;font-weight:500;}
        .note-wrap{margin-top:20px;margin-bottom:24px;}
        .note-label{font-size:10px;font-weight:500;letter-spacing:1px;text-transform:uppercase;color:var(--gray);margin-bottom:8px;display:block;}
        .note-wrap textarea{width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:16px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--black);background:white;outline:none;resize:none;transition:border-color .2s;line-height:1.6;}
        .note-wrap textarea:focus{border-color:var(--gold);}
        .action-wrap{display:flex;gap:12px;align-items:center;margin-bottom:20px;}
        .btn-checkout{flex:1;padding:16px;background:var(--black);color:white;border:none;border-radius:40px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;transition:all .25s;}
        .btn-checkout:hover{background:var(--brown);}
        .btn-cart{width:52px;height:52px;flex-shrink:0;border:1.5px solid var(--border);background:white;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;}
        .btn-cart:hover{background:var(--black);border-color:var(--black);}
        .btn-cart:hover svg{stroke:white;}
        .btn-cart svg{width:18px;height:18px;stroke:var(--black);stroke-width:1.75;fill:none;transition:stroke .2s;}
        .trust-row{display:flex;gap:20px;margin-top:20px;padding-top:20px;border-top:1px solid var(--border);flex-wrap:wrap;}
        .trust-item{display:flex;align-items:center;gap:8px;font-size:11px;color:var(--gray);}
        .trust-item svg{width:14px;height:14px;stroke:var(--gold);stroke-width:1.75;fill:none;flex-shrink:0;}
        .desc-section{margin-top:36px;padding-top:28px;border-top:1px solid var(--border);}
        .desc-title{font-family:'Playfair Display',serif;font-size:16px;margin-bottom:12px;color:var(--black);}
        .desc-text{font-size:13px;color:var(--gray);line-height:1.85;}
        .related-section{max-width:1240px;margin:0 auto 80px;padding:0 40px;}
        .related-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;}
        .related-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:6px;}
        .related-title{font-family:'Playfair Display',serif;font-size:24px;font-weight:400;color:var(--black);}
        .related-link{font-size:9px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;color:var(--black);text-decoration:none;border-bottom:1px solid var(--black);padding-bottom:2px;opacity:.6;}
        .related-link:hover{opacity:1;}
        .related-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
        .rel-card{cursor:pointer;transition:transform .3s;}
        .rel-card:hover{transform:translateY(-5px);}
        .rel-img{aspect-ratio:3/4;border-radius:16px;overflow:hidden;background:var(--cream2);margin-bottom:12px;}
        .rel-img img{width:100%;height:100%;object-fit:cover;object-position:top;transition:transform .5s;}
        .rel-card:hover .rel-img img{transform:scale(1.04);}
        .rel-cat{font-size:9px;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:3px;}
        .rel-name{font-size:13px;font-weight:500;color:var(--black);margin-bottom:6px;}
        .rel-price{font-size:14px;font-weight:600;color:var(--black);}
        .footer{background:var(--black);color:rgba(255,255,255,.35);padding:32px 48px;display:flex;justify-content:space-between;align-items:center;font-size:11px;}
        .lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:3000;align-items:center;justify-content:center;backdrop-filter:blur(6px);}
        .lightbox.active{display:flex;}
        .lightbox img{max-width:88vw;max-height:88vh;object-fit:contain;border-radius:12px;}
        .lightbox-close{position:absolute;top:20px;right:24px;color:white;font-size:32px;cursor:pointer;opacity:.7;transition:opacity .2s;}
        .lightbox-close:hover{opacity:1;}
        .toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--black);color:white;padding:12px 28px;border-radius:40px;font-size:12px;font-weight:500;opacity:0;transition:all .3s;z-index:9999;pointer-events:none;white-space:nowrap;}
        .toast.show{opacity:1;transform:translateX(-50%) translateY(0);}
        @media(max-width:900px){.detail-grid{grid-template-columns:1fr;gap:36px;}.gallery-col{position:static;}.detail-page,.related-section,.breadcrumb{padding-left:20px;padding-right:20px;}.related-grid{grid-template-columns:repeat(2,1fr);}.navbar{padding:0 20px;}.footer{flex-direction:column;gap:8px;text-align:center;padding:24px 20px;}}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-left">
        <a href="{{ url()->previous() }}" class="back-btn">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
            Kembali
        </a>
    </div>
    <a href="{{ route('home') }}" class="nav-logo">{{ $settings['shop_name'] ?? 'Velorina Collection' }}</a>
    <div class="nav-right">
        <a href="{{ route('cart') }}" class="nav-icon-link" style="position:relative;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            <span id="cartBadge" style="display:none;position:absolute;top:-5px;right:-5px;background:var(--brown);color:white;font-size:9px;min-width:16px;height:16px;border-radius:50%;align-items:center;justify-content:center;font-weight:600;padding:0 3px;"></span>
        </a>
    </div>
</nav>

<div class="breadcrumb">
    <a href="{{ route('home') }}">Beranda</a><span>/</span>
    <a href="{{ route('home') }}#katalog">Katalog</a><span>/</span>
    <span style="color:var(--black);opacity:1;">{{ $produk->nama }}</span>
</div>

<div class="detail-page">
    <div class="detail-grid">

        {{-- KIRI: GALERI --}}
        <div class="gallery-col">
            <div class="main-photo-wrap" onclick="openLightbox(document.getElementById('mainPhoto').src)">
                <img id="mainPhoto"
                     src="{{ $produk->gambar ?? 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=600&h=750&fit=crop' }}"
                     alt="{{ $produk->nama }}"
                     onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=600&h=750&fit=crop'">
                @if($produk->harga_coret)
                    @php $disc=round((($produk->harga_coret-$produk->harga)/$produk->harga_coret)*100); @endphp
                    <div class="photo-badge sale">Sale -{{ $disc }}%</div>
                @elseif($produk->is_best_seller)
                    <div class="photo-badge">Best Seller</div>
                @endif
                <div class="zoom-hint">Klik untuk perbesar</div>
            </div>
            @if(count($galeri) > 0)
            <div class="thumb-strip">
                @if($produk->gambar)
                <div class="thumb-item active" onclick="switchPhoto(this,'{{ $produk->gambar }}')">
                    <img src="{{ $produk->gambar }}" alt="{{ $produk->nama }}" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=120&h=150&fit=crop'">
                </div>
                @endif
                @foreach($galeri as $item)
                <div class="thumb-item" onclick="switchPhoto(this,'{{ $item['url'] }}')">
                    <img src="{{ $item['url'] }}" alt="{{ $item['desc']??'' }}" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=120&h=150&fit=crop'">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- KANAN: INFO --}}
        <div class="info-col">
            <div class="prod-eyebrow">{{ ucfirst(str_replace('-',' ',$produk->kategori)) }}</div>
            <h1 class="prod-name">{{ $produk->nama }}</h1>

            {{-- HARGA DINAMIS --}}
            <div class="price-row">
                <span class="price-now" id="displayHarga">Rp {{ number_format($produk->harga,0,',','.') }}</span>
                @if($produk->harga_coret)
                    <span class="price-old" id="displayHargaCoret">Rp {{ number_format($produk->harga_coret,0,',','.') }}</span>
                    @php $disc=round((($produk->harga_coret-$produk->harga)/$produk->harga_coret)*100); @endphp
                    <span class="disc-badge" id="displayDisc">-{{ $disc }}%</span>
                @endif
            </div>

            {{-- Warna --}}
            @if(count($galeri) > 0)
            <div class="opt-section">
                <div class="opt-label">Warna <em id="selectedColorLabel">{{ $galeri[0]['desc']??'' }}</em></div>
                <div class="color-grid">
                    @foreach($galeri as $i => $item)
                    <div class="color-item {{ $i===0?'active':'' }}"
                         data-url="{{ $item['url'] }}"
                         data-desc="{{ $item['desc']??'Warna '.($i+1) }}"
                         onclick="selectColor(this)">
                        <div class="color-thumb">
                            <img src="{{ $item['url'] }}" alt="{{ $item['desc']??'' }}" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=80&h=100&fit=crop'">
                        </div>
                        <span class="color-label">{{ $item['desc']??'Warna '.($i+1) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Ukuran dengan harga per ukuran --}}
            @php
                $ukuranList=[];
                if($produk->ukuran){
                    $decoded=json_decode($produk->ukuran,true);
                    $ukuranList=is_array($decoded)?$decoded:[];
                }
                $hargaPerUkuran=$produk->harga_per_ukuran??[];
                if(is_string($hargaPerUkuran)) $hargaPerUkuran=json_decode($hargaPerUkuran,true)??[];
            @endphp
            <div class="opt-section">
                <div class="opt-label">
                    Ukuran
                    <em id="selectedSizeLabel">{{ !empty($ukuranList)?$ukuranList[0]:'M' }}</em>
                </div>
                <div class="size-grid">
                    @if(!empty($ukuranList))
                        @foreach($ukuranList as $i => $sz)
                        @php
                            $hargaSz=isset($hargaPerUkuran[$sz])&&$hargaPerUkuran[$sz]>0?(int)$hargaPerUkuran[$sz]:(int)$produk->harga;
                            $beda=$hargaSz!=(int)$produk->harga;
                        @endphp
                        <button class="size-btn {{ $i===0?'active':'' }}"
                                data-size="{{ $sz }}"
                                data-harga="{{ $hargaSz }}"
                                data-harga-coret="{{ $produk->harga_coret??'' }}"
                                onclick="selectSize(this,'{{ $sz }}')">
                            {{ $sz }}
                            @if($beda)
                                <span class="size-price-tag">Rp {{ number_format($hargaSz,0,',','.') }}</span>
                            @endif
                        </button>
                        @endforeach
                    @else
                        @foreach(['S','M','L','XL','XXL'] as $sz)
                        <button class="size-btn {{ $sz==='M'?'active':'' }}"
                                data-size="{{ $sz }}"
                                data-harga="{{ $produk->harga }}"
                                data-harga-coret="{{ $produk->harga_coret??'' }}"
                                onclick="selectSize(this,'{{ $sz }}')">{{ $sz }}</button>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Jumlah --}}
            <div class="opt-section">
                <div class="opt-label">Jumlah</div>
                <div style="display:flex;align-items:center;gap:20px;">
                    <div class="qty-row">
                        <button class="qty-btn" onclick="changeQty(-1)">-</button>
                        <span class="qty-num" id="qtyNum">1</span>
                        <button class="qty-btn" onclick="changeQty(1)">+</button>
                    </div>
                    <span style="font-size:12px;color:var(--gray);">Stok: {{ $produk->stok??0 }} tersedia</span>
                </div>
            </div>

            <div class="note-wrap">
                <span class="note-label">Catatan (opsional)</span>
                <textarea id="orderNote" rows="2" placeholder="cth: minta warna lain, ukuran khusus, dll"></textarea>
            </div>

            <div class="action-wrap">
                <button class="btn-checkout" onclick="goToCheckout()">Beli Sekarang</button>
                <button class="btn-cart" onclick="addToCart()" title="Masukkan Keranjang" id="cartBtn">
                    <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                </button>
            </div>

            <div class="trust-row">
                <div class="trust-item"><svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>Gratis Ongkir</div>
                <div class="trust-item"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Kualitas Terjamin</div>
                <div class="trust-item"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>Respon Cepat</div>
            </div>

            @if($produk->deskripsi)
            <div class="desc-section">
                <div class="desc-title">Deskripsi Produk</div>
                <p class="desc-text">{{ $produk->deskripsi }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

@if($produkLain->count() > 0)
<div class="related-section">
    <div class="related-head">
        <div><div class="related-eyebrow">Koleksi Lainnya</div><div class="related-title">Produk Serupa</div></div>
        <a href="{{ route('home') }}#katalog" class="related-link">Lihat Semua</a>
    </div>
    <div class="related-grid">
        @foreach($produkLain as $p)
        <div class="rel-card" onclick="window.location='{{ route('produk.detail',$p->slug) }}'">
            <div class="rel-img"><img src="{{ $p->gambar??'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop' }}" alt="{{ $p->nama }}" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop'"></div>
            <div class="rel-cat">{{ ucfirst(str_replace('-',' ',$p->kategori)) }}</div>
            <div class="rel-name">{{ $p->nama }}</div>
            <div class="rel-price">Rp {{ number_format($p->harga,0,',','.') }}</div>
        </div>
        @endforeach
    </div>
</div>
@endif

<footer class="footer">
    <span>© 2024 {{ $settings['shop_name']??'Velorina Collection' }}</span>
    <span>WA: {{ $settings['shop_whatsapp']??'0812-2128-9047' }}</span>
</footer>

<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close">✕</span>
    <img id="lightboxImg" src="" alt="">
</div>
<div class="toast" id="toast"></div>

<script>
const CSRF       = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const product    = @json($produk);
const galeri     = @json($galeri);
const produkSlug = "{{ $produk->slug }}";
const isLoggedIn = {{ Auth::check()?'true':'false' }};
const loginUrl   = "{{ route('login') }}";

let selectedColor = galeri.length > 0 ? (galeri[0].desc||'Warna 1') : '-';
let selectedSize  = document.querySelector('.size-btn.active')?.dataset.size || 'M';
let currentHarga  = parseInt(document.querySelector('.size-btn.active')?.dataset.harga || product.harga);
let currentQty    = 1;
const stokMax     = {{ $produk->stok??99 }};

function formatRp(num) {
    return 'Rp ' + parseInt(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.');
}

function switchPhoto(el, url) {
    document.getElementById('mainPhoto').src = url;
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

function selectColor(el) {
    document.querySelectorAll('.color-item').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    selectedColor = el.getAttribute('data-desc');
    document.getElementById('selectedColorLabel').innerText = selectedColor;
    document.getElementById('mainPhoto').src = el.getAttribute('data-url');
}

function selectSize(btn, size) {
    selectedSize  = size;
    currentHarga  = parseInt(btn.dataset.harga);
    const hargaCoret = btn.dataset.hargaCoret ? parseInt(btn.dataset.hargaCoret) : null;

    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('selectedSizeLabel').innerText = size;
    document.getElementById('displayHarga').innerText = formatRp(currentHarga);

    const discEl  = document.getElementById('displayDisc');
    const coretEl = document.getElementById('displayHargaCoret');
    if (hargaCoret && hargaCoret > currentHarga) {
        const disc = Math.round(((hargaCoret - currentHarga) / hargaCoret) * 100);
        if (coretEl) { coretEl.innerText = formatRp(hargaCoret); coretEl.style.display=''; }
        if (discEl)  { discEl.innerText  = '-'+disc+'%'; discEl.style.display=''; }
    } else {
        if (coretEl) coretEl.style.display = 'none';
        if (discEl)  discEl.style.display  = 'none';
    }
}

function changeQty(dir) {
    currentQty = Math.max(1, Math.min(stokMax, currentQty + dir));
    document.getElementById('qtyNum').innerText = currentQty;
}

function redirectToLogin() {
    showToast('Silakan login terlebih dahulu!');
    setTimeout(() => { window.location.href = loginUrl+'?redirect='+encodeURIComponent(window.location.href); }, 1200);
}

function goToCheckout() {
    if (!isLoggedIn) { redirectToLogin(); return; }
    window.location.href = `/checkout/now/${produkSlug}?ukuran=${encodeURIComponent(selectedSize)}&qty=${currentQty}`;
}

function addToCart() {
    if (!isLoggedIn) { redirectToLogin(); return; }
    const btn = document.getElementById('cartBtn');
    btn.disabled = true;
    fetch('{{ route("cart.add") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({
            slug:produkSlug, nama:product.nama, kategori:product.kategori,
            gambar:product.gambar, harga:currentHarga,
            harga_coret:product.harga_coret, warna:selectedColor,
            ukuran:selectedSize, jumlah:currentQty,
        }),
    })
    .then(r=>{ if(!r.ok) throw new Error('error'); return r.json(); })
    .then(data=>{
        if(!data.success) throw new Error(data.message||'Gagal');
        updateCartBadge(data.count);
        btn.querySelector('svg').style.stroke='#2d7a45';
        showToast('Ditambahkan ke keranjang');
        setTimeout(()=>{ btn.disabled=false; btn.querySelector('svg').style.stroke=''; },2000);
    })
    .catch(()=>{ btn.disabled=false; showToast('Gagal menambahkan ke keranjang'); });
}

function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    badge.innerText = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
}
fetch('{{ route("cart.count") }}').then(r=>r.json()).then(d=>updateCartBadge(d.count)).catch(()=>{});

function openLightbox(src) { document.getElementById('lightboxImg').src=src; document.getElementById('lightbox').classList.add('active'); }
function closeLightbox()   { document.getElementById('lightbox').classList.remove('active'); }
document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeLightbox(); });

function showToast(msg) {
    const t=document.getElementById('toast');
    t.innerText=msg; t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'),2500);
}
</script>
</body>
</html>