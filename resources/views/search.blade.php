<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari "{{ $q }}" — Velorina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        :root{--cream:#F5EFE6;--cream2:#EDE4D8;--brown:#6B3F2A;--brown-dark:#3D2314;--gray:#9E8C7E;--border:#DDD0BC;--gold:#C6A96B;}
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--brown-dark);}
        .navbar{position:sticky;top:0;z-index:100;background:rgba(245,239,230,.97);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:15px;font-weight:500;letter-spacing:2px;color:var(--brown-dark);text-decoration:none;}
        .search-bar-wrap{flex:1;max-width:480px;margin:0 40px;}
        .search-bar{display:flex;align-items:center;background:white;border:1.5px solid var(--border);border-radius:100px;padding:8px 20px;gap:10px;}
        .search-bar input{border:none;outline:none;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--brown-dark);background:transparent;flex:1;}
        .search-bar button{background:none;border:none;cursor:pointer;color:var(--gray);}
        .search-bar svg{width:16px;height:16px;}
        .container{max-width:1200px;margin:0 auto;padding:48px 60px;}
        .result-info{font-size:13px;color:var(--gray);margin-bottom:36px;}
        .result-info strong{color:var(--brown-dark);}
        .products-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
        .product-card{background:white;cursor:pointer;border-radius:16px;overflow:hidden;transition:all .3s;border:1px solid var(--border);display:block;text-decoration:none;color:inherit;}
        .product-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(107,63,42,.1);}
        .product-img{aspect-ratio:3/4;overflow:hidden;background:var(--cream2);}
        .product-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s;}
        .product-card:hover .product-img img{transform:scale(1.05);}
        .product-info{padding:16px;}
        .product-cat{font-size:8px;color:var(--gray);letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;}
        .product-name{font-family:'Playfair Display',serif;font-size:15px;margin-bottom:8px;}
        .product-price{font-size:14px;font-weight:600;color:var(--brown-dark);margin-bottom:12px;}
        .product-btn{width:100%;padding:10px;background:transparent;color:var(--brown-dark);border:1.5px solid var(--border);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:9px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all .2s;}
        .product-btn:hover{background:var(--brown-dark);color:var(--cream);border-color:var(--brown-dark);}
        .empty{text-align:center;padding:80px;color:var(--gray);}
        .empty-title{font-family:'Playfair Display',serif;font-size:22px;margin-bottom:8px;color:var(--brown-dark);}
        @media(max-width:768px){.navbar{padding:0 20px;}.search-bar-wrap{margin:0 16px;}.container{padding:32px 20px;}.products-grid{grid-template-columns:repeat(2,1fr);}}
        @media(max-width:480px){.products-grid{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">Velorina</a>
    <div class="search-bar-wrap">
        <form action="{{ route('search') }}" method="GET">
            <div class="search-bar">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk..." autofocus>
                <button type="submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
        </form>
    </div>
    <a href="{{ route('home') }}" style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--gray);text-decoration:none;">← Kembali</a>
</nav>

<div class="container">
    @if($q)
        <p class="result-info">
            Menampilkan <strong>{{ $produk->count() }} hasil</strong> untuk "<strong>{{ $q }}</strong>"
        </p>
    @endif

    @if($produk->count() > 0)
    <div class="products-grid">
        @foreach($produk as $p)
        <a class="product-card" href="{{ route('produk.detail', $p->slug) }}">
            <div class="product-img">
                <img src="{{ $p->gambar ?? 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=400&h=550&fit=crop' }}"
                     alt="{{ $p->nama }}"
                     onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=400&h=550&fit=crop'">
            </div>
            <div class="product-info">
                <div class="product-cat">{{ ucfirst($p->kategori) }}</div>
                <div class="product-name">{{ $p->nama }}</div>
                <div class="product-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                <span class="product-btn">Beli Sekarang</span>
            </div>
        </a>
        @endforeach
    </div>
    @else
    <div class="empty">
        <div class="empty-title">Produk tidak ditemukan</div>
        <p style="font-size:12px;">Coba kata kunci lain</p>
    </div>
    @endif
</div>
</body>
</html>