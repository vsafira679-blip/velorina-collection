<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk — {{ $settings['shop_name'] ?? 'Velorina Collection' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{
            --cream:#F5F0E8;--cream2:#EDE6D8;--cream3:#E0D5C2;
            --black:#2C2416;--brown:#6B4C2A;--brown-dark:#4D331F;
            --gray:#8B7E6E;--border:#DDD5C5;--gold:#C6A15B;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--black);font-weight:300;}

        /* NAVBAR */
        .navbar{position:sticky;top:0;z-index:100;background:rgba(245,240,232,.97);backdrop-filter:blur(18px);border-bottom:1px solid var(--border);padding:0 48px;height:68px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;letter-spacing:3px;text-transform:uppercase;color:var(--black);text-decoration:none;}
        .nav-actions{display:flex;align-items:center;gap:12px;}
        .back-btn{display:inline-flex;align-items:center;gap:8px;border:1.5px solid var(--border);color:var(--black);padding:8px 20px;border-radius:40px;text-decoration:none;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;transition:all .2s;background:white;}
        .back-btn:hover{background:var(--black);color:white;border-color:var(--black);}
        .nav-icon{width:36px;height:36px;display:flex;align-items:center;justify-content:center;border:none;border-radius:50%;background:transparent;color:var(--black);cursor:pointer;transition:all .2s;text-decoration:none;position:relative;}
        .nav-icon:hover{background:var(--cream2);}
        .nav-icon svg{width:18px;height:18px;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round;fill:none;stroke:currentColor;}

        /* PAGE HEADER */
        .page-header{background:var(--cream2);padding:52px 48px 40px;}
        .page-header-inner{max-width:1200px;margin:0 auto;}
        .page-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:10px;}
        .page-title{font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3.2rem);font-weight:400;color:var(--black);margin-bottom:8px;}
        .page-desc{font-size:13px;color:var(--gray);}

        /* MAIN */
        .katalog-page{max-width:1200px;margin:0 auto;padding:40px 48px 80px;}

        /* FILTER + SORT BAR */
        .filter-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;gap:16px;flex-wrap:wrap;}
        .filter-pills{display:flex;gap:8px;flex-wrap:wrap;}
        .filter-pill{padding:7px 20px;border:1px solid var(--border);background:white;color:var(--gray);font-family:'DM Sans',sans-serif;font-size:9.5px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all .2s;border-radius:40px;}
        .filter-pill:hover{border-color:var(--black);color:var(--black);}
        .filter-pill.active{background:var(--black);border-color:var(--black);color:white;}
        .sort-wrap{display:flex;align-items:center;gap:10px;flex-shrink:0;}
        .sort-label{font-size:10px;color:var(--gray);letter-spacing:1px;text-transform:uppercase;}
        .sort-select{padding:7px 14px;border:1px solid var(--border);border-radius:40px;font-family:'DM Sans',sans-serif;font-size:11px;color:var(--black);background:white;outline:none;cursor:pointer;}

        /* RESULT COUNT */
        .result-count{font-size:12px;color:var(--gray);margin-bottom:24px;}
        .result-count span{color:var(--black);font-weight:500;}

        /* GRID */
        .products-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
        .product-card{background:white;border-radius:16px;border:1px solid var(--border);overflow:hidden;transition:all .25s;cursor:pointer;}
        .product-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.08);}
        .product-img{aspect-ratio:3/4;position:relative;overflow:hidden;background:var(--cream2);}
        .product-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s;display:block;}
        .product-card:hover .product-img img{transform:scale(1.04);}
        .product-tag{position:absolute;top:10px;left:10px;z-index:3;background:var(--black);color:white;font-size:8px;font-weight:600;letter-spacing:1px;text-transform:uppercase;padding:4px 10px;border-radius:30px;}
        .product-tag.sale{background:#b83a3a;}
        .product-info{padding:14px;}
        .product-cat{font-size:8.5px;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:4px;}
        .product-name{font-size:13px;font-weight:500;color:var(--black);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .product-stars{font-size:10px;color:var(--gold);margin-bottom:6px;}
        .product-price-row{display:flex;align-items:center;gap:6px;margin-bottom:10px;}
        .product-price{font-size:14px;font-weight:600;color:var(--black);}
        .product-price-old{font-size:11px;color:var(--gray);text-decoration:line-through;}
        .product-actions{display:flex;gap:7px;}
        .product-actions .btn-detail{flex:1;}
        .btn-detail{padding:9px;background:white;color:var(--black);border:1.5px solid var(--border);border-radius:30px;font-family:'DM Sans',sans-serif;font-size:9px;font-weight:500;letter-spacing:1px;text-transform:uppercase;cursor:pointer;transition:all .2s;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;}
        .btn-detail:hover{border-color:var(--black);background:var(--cream2);}
        .btn-add-cart{width:40px;flex-shrink:0;padding:0;background:var(--black);color:white;border:1.5px solid var(--black);border-radius:30px;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;height:36px;}
        .btn-add-cart:hover{background:var(--brown);border-color:var(--brown);}
        .btn-add-cart.added{background:#2d7a45;border-color:#2d7a45;}

        /* ── PAGINATION PROFESIONAL ── */
        .pagination-section{margin-top:56px;padding-top:40px;border-top:1px solid var(--border);display:flex;flex-direction:column;align-items:center;gap:24px;}
        .pagination-info{font-size:10px;color:var(--gray);letter-spacing:2px;text-transform:uppercase;}
        .pagination-info span{color:var(--black);}
        .pagination-controls{display:flex;align-items:center;gap:0;}

        .pg-arrow{width:52px;height:52px;border-radius:50%;border:1.5px solid var(--border);background:white;color:var(--black);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .25s;flex-shrink:0;}
        .pg-arrow:hover:not(:disabled){background:var(--black);border-color:var(--black);color:white;}
        .pg-arrow:disabled{opacity:.25;cursor:not-allowed;}
        .pg-arrow svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round;}

        .pg-counter{display:flex;align-items:center;gap:0;padding:0 32px;}
        .pg-current{font-family:'Playfair Display',serif;font-size:28px;font-weight:400;color:var(--black);line-height:1;min-width:36px;text-align:center;}
        .pg-divider{font-size:13px;color:var(--border);margin:0 14px;font-weight:300;user-select:none;}
        .pg-total{font-family:'Playfair Display',serif;font-size:18px;font-weight:400;color:var(--gray);line-height:1;min-width:28px;text-align:center;}

        .pg-dots{display:flex;gap:6px;padding:0 28px;}
        .pg-dot{width:6px;height:6px;border-radius:50%;background:var(--border);cursor:pointer;transition:all .25s;}
        .pg-dot.active{background:var(--black);width:20px;border-radius:3px;}
        .pg-dot:hover:not(.active){background:var(--gray);}

        /* KOSONG */
        .empty-state{text-align:center;padding:80px 20px;color:var(--gray);}
        .empty-state-title{font-family:'Playfair Display',serif;font-size:22px;color:var(--black);margin-bottom:8px;}

        /* TOAST */
        .toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--black);color:white;padding:12px 28px;border-radius:40px;font-size:12px;font-weight:500;opacity:0;transition:all .3s;z-index:9999;pointer-events:none;}
        .toast.show{opacity:1;transform:translateX(-50%) translateY(0);}

        /* FOOTER */
        .footer{background:var(--black);color:rgba(255,255,255,.3);padding:28px 48px;display:flex;justify-content:space-between;align-items:center;font-size:11px;}

        @media(max-width:1024px){.products-grid{grid-template-columns:repeat(3,1fr)}}
        @media(max-width:768px){
            .navbar,.page-header,.katalog-page,.footer{padding-left:20px;padding-right:20px;}
            .products-grid{grid-template-columns:repeat(2,1fr);}
            .filter-bar{flex-direction:column;align-items:flex-start;}
            .pg-arrow{width:44px;height:44px;}
            .pg-counter{padding:0 20px;}
            .pg-current{font-size:22px;}
        }
        @media(max-width:400px){.products-grid{grid-template-columns:1fr;}}
    </style>
</head>
<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">{{ $settings['shop_name'] ?? 'Velorina Collection' }}</a>
    <div class="nav-actions">
        <a href="{{ route('cart') }}" class="nav-icon" title="Keranjang" style="position:relative;">
            <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            <span id="cartBadge" style="display:none;position:absolute;top:-5px;right:-5px;background:var(--brown-dark);color:white;font-size:9px;min-width:16px;height:16px;border-radius:50%;align-items:center;justify-content:center;font-weight:600;padding:0 3px;"></span>
        </a>
        <a href="{{ route('home') }}" class="back-btn">← Beranda</a>
    </div>
</nav>

<div class="page-header">
    <div class="page-header-inner">
        <div class="page-eyebrow">Produk Kami</div>
        <h1 class="page-title">Katalog Lengkap</h1>
        <p class="page-desc">Temukan koleksi busana muslimah premium pilihan Velorina</p>
    </div>
</div>

<div class="katalog-page">

    <div class="filter-bar">
        <div class="filter-pills">
            <button class="filter-pill active" onclick="filterBy('all')" data-cat="all">Semua</button>
            @foreach($kategoris as $kat)
            <button class="filter-pill" onclick="filterBy('{{ $kat->slug }}')" data-cat="{{ $kat->slug }}">{{ $kat->nama }}</button>
            @endforeach
        </div>
        <div class="sort-wrap">
            <span class="sort-label">Urutkan</span>
            <select class="sort-select" id="sortSelect" onchange="sortProduk(this.value)">
                <option value="terbaru">Terbaru</option>
                <option value="harga_asc">Harga Terendah</option>
                <option value="harga_desc">Harga Tertinggi</option>
                <option value="nama">Nama A-Z</option>
            </select>
        </div>
    </div>

    <p class="result-count">Menampilkan <span id="resultCount">0</span> produk</p>

    <div class="products-grid" id="productsGrid"></div>

    {{-- PAGINATION --}}
    <div class="pagination-section" id="paginationSection" style="display:none;">

        {{-- INFO --}}
        <div class="pagination-info">
            Halaman <span id="pgInfoCurrent">1</span> dari <span id="pgInfoTotal">1</span>
            &nbsp;·&nbsp; <span id="pgInfoItems">0</span> produk
        </div>

        {{-- CONTROLS --}}
        <div style="display:flex;align-items:center;gap:20px;">

            {{-- PREV --}}
            <button class="pg-arrow" id="pgPrev" onclick="goPage(currentPage - 1)" disabled>
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            {{-- COUNTER --}}
            <div class="pg-counter">
                <span class="pg-current" id="pgCurrent">01</span>
                <span class="pg-divider">/</span>
                <span class="pg-total" id="pgTotal">01</span>
            </div>

            {{-- NEXT --}}
            <button class="pg-arrow" id="pgNext" onclick="goPage(currentPage + 1)">
                <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </button>

        </div>

        {{-- DOTS --}}
        <div class="pg-dots" id="pgDots"></div>

    </div>

</div>

<footer class="footer">
    <span>© 2026 {{ $settings['shop_name'] ?? 'Velorina Collection' }}</span>
    <span>WA: {{ $settings['shop_whatsapp'] ?? '0812-2128-9047' }}</span>
</footer>

<div class="toast" id="toast"></div>

<script>
const CSRF     = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const PER_PAGE = 12;

// Semua produk dari Laravel
const allProducts = @json($produk->map(function($p) {
    return [
        'slug'      => $p->slug,
        'nama'      => $p->nama,
        'kategori'  => $p->kategori,
        'harga'     => $p->harga,
        'harga_coret'=> $p->harga_coret,
        'gambar'    => $p->gambar,
        'is_best_seller' => $p->is_best_seller,
        'created_at'=> $p->created_at->timestamp,
        'detail_url'=> route('produk.detail', $p->slug),
    ];
}));

let filteredProducts = [...allProducts];
let currentPage      = 1;
let totalPages       = 1;

/* ── RENDER GRID ── */
function renderGrid() {
    const grid  = document.getElementById('productsGrid');
    const start = (currentPage - 1) * PER_PAGE;
    const end   = start + PER_PAGE;
    const page  = filteredProducts.slice(start, end);

    if (filteredProducts.length === 0) {
        grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1;">
            <div class="empty-state-title">Belum ada produk</div>
            <p>Coba filter lain.</p>
        </div>`;
        document.getElementById('paginationSection').style.display = 'none';
        document.getElementById('resultCount').innerText = 0;
        return;
    }

    grid.innerHTML = page.map(p => `
        <div class="product-card"
             data-kategori="${p.kategori}"
             data-harga="${p.harga}"
             data-nama="${p.nama}"
             data-created="${p.created_at}">
            <div class="product-img" onclick="window.location='${p.detail_url}'">
                <img src="${p.gambar || 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop'}"
                     alt="${p.nama}" loading="lazy"
                     onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop'">
                ${p.harga_coret ? '<span class="product-tag sale">Sale</span>' : (p.is_best_seller ? '<span class="product-tag">Best Seller</span>' : '')}
            </div>
            <div class="product-info">
                <div class="product-cat">${p.kategori.replace(/-/g,' ')}</div>
                <div class="product-name" onclick="window.location='${p.detail_url}'">${p.nama}</div>
                <div class="product-stars">★★★★★</div>
                <div class="product-price-row">
                    <span class="product-price">Rp ${p.harga.toLocaleString('id-ID')}</span>
                    ${p.harga_coret ? `<span class="product-price-old">Rp ${p.harga_coret.toLocaleString('id-ID')}</span>` : ''}
                </div>
                <div class="product-actions">
                    <a href="${p.detail_url}" class="btn-detail">Lihat Detail</a>
                    <button class="btn-add-cart" title="Tambah ke keranjang"
                            onclick="addToCart(this,'${p.slug}','${p.nama.replace(/'/g,"\\'")}','${p.kategori}','${p.gambar}',${p.harga},${p.harga_coret||'null'})">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    `).join('');

    updatePagination();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ── UPDATE PAGINATION UI ── */
function updatePagination() {
    totalPages = Math.ceil(filteredProducts.length / PER_PAGE);
    const section = document.getElementById('paginationSection');

    document.getElementById('resultCount').innerText = filteredProducts.length;

    if (totalPages <= 1) {
        section.style.display = 'none';
        return;
    }

    section.style.display = 'flex';

    // Counter angka dengan leading zero
    const cur  = String(currentPage).padStart(2, '0');
    const tot  = String(totalPages).padStart(2, '0');
    document.getElementById('pgCurrent').innerText   = cur;
    document.getElementById('pgTotal').innerText     = tot;
    document.getElementById('pgInfoCurrent').innerText = currentPage;
    document.getElementById('pgInfoTotal').innerText   = totalPages;
    document.getElementById('pgInfoItems').innerText   = filteredProducts.length;

    // Tombol prev / next
    document.getElementById('pgPrev').disabled = currentPage === 1;
    document.getElementById('pgNext').disabled = currentPage === totalPages;

    // Dots
    const dotsEl = document.getElementById('pgDots');
    const MAX_DOTS = 8;
    if (totalPages <= MAX_DOTS) {
        dotsEl.innerHTML = Array.from({length: totalPages}, (_, i) =>
            `<div class="pg-dot ${i+1 === currentPage ? 'active' : ''}" onclick="goPage(${i+1})"></div>`
        ).join('');
    } else {
        // Hanya tampilkan dots sekitar halaman aktif
        let dots = [];
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || Math.abs(i - currentPage) <= 2) {
                dots.push(`<div class="pg-dot ${i === currentPage ? 'active' : ''}" onclick="goPage(${i})"></div>`);
            } else if (dots[dots.length-1] !== '<div class="pg-dot gap" style="cursor:default;background:none;width:4px;"></div>') {
                dots.push('<div class="pg-dot gap" style="cursor:default;background:none;width:4px;"></div>');
            }
        }
        dotsEl.innerHTML = dots.join('');
    }
}

/* ── GO TO PAGE ── */
function goPage(page) {
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderGrid();
}

/* ── FILTER ── */
function filterBy(cat) {
    document.querySelectorAll('.filter-pill').forEach(b =>
        b.classList.toggle('active', b.getAttribute('data-cat') === cat)
    );
    const sort = document.getElementById('sortSelect').value;
    filteredProducts = cat === 'all'
        ? [...allProducts]
        : allProducts.filter(p => p.kategori === cat);
    applySortToFiltered(sort);
    currentPage = 1;
    renderGrid();
}

/* ── SORT ── */
function sortProduk(val) {
    applySortToFiltered(val);
    currentPage = 1;
    renderGrid();
}

function applySortToFiltered(val) {
    filteredProducts.sort((a, b) => {
        if (val === 'harga_asc')  return a.harga - b.harga;
        if (val === 'harga_desc') return b.harga - a.harga;
        if (val === 'nama')       return a.nama.localeCompare(b.nama);
        return b.created_at - a.created_at;
    });
}

/* ── CART ── */
function addToCart(btn, slug, nama, kategori, gambar, harga, harga_coret) {
    btn.disabled = true;
    fetch('{{ route("cart.add") }}', {
        method : 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body   : JSON.stringify({ slug, nama, kategori, gambar, harga, harga_coret, warna: '-', ukuran: 'M', jumlah: 1 }),
    })
    .then(r => {
        if (!(r.headers.get('content-type') || '').includes('application/json')) throw new Error('redirect');
        return r.json();
    })
    .then(data => {
        if (!data.success) throw new Error(data.message);
        btn.classList.add('added');
        updateCartBadge(data.count);
        showToast('Produk ditambahkan ke keranjang');
        setTimeout(() => { btn.disabled = false; btn.classList.remove('added'); }, 2000);
    })
    .catch(err => {
        btn.disabled = false;
        showToast((err.message||'').includes('redirect') ? 'Silakan login terlebih dahulu' : 'Gagal menambahkan produk');
    });
}

function updateCartBadge(count) {
    const b = document.getElementById('cartBadge');
    if (!b) return;
    b.innerText = count;
    b.style.display = count > 0 ? 'flex' : 'none';
}

fetch('{{ route("cart.count") }}').then(r => r.json()).then(d => updateCartBadge(d.count));

function showToast(msg) {
    const t = document.getElementById('toast');
    t.innerText = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
}

// Init
document.addEventListener('DOMContentLoaded', () => {
    @if(request('kategori'))
    filterBy('{{ request('kategori') }}');
    @else
    renderGrid();
    @endif
});
</script>
</body>
</html>