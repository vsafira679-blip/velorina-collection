<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja — Velorina Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{
            --cream:#F5F0E8;--cream2:#EDE6D8;--cream3:#E0D5C2;
            --white:#fff;--black:#2C2416;--brown:#6B4C2A;
            --gray:#8B7E6E;--border:#DDD5C5;--gold:#C6A15B;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--black);font-weight:300;min-height:100vh;}

        /* NAVBAR — back kiri, logo tengah */
        .navbar{
            position:sticky;top:0;z-index:100;
            background:rgba(245,240,232,.97);backdrop-filter:blur(18px);
            border-bottom:1px solid var(--border);
            padding:0 48px;height:68px;
            display:grid;
            grid-template-columns:1fr auto 1fr;
            align-items:center;
        }
        .nav-back{justify-self:start;}
        .nav-logo{
            font-family:'Playfair Display',serif;font-size:16px;font-weight:400;
            letter-spacing:3px;text-transform:uppercase;color:var(--black);
            text-decoration:none;justify-self:center;
        }
        .back-btn{
            display:inline-flex;align-items:center;gap:8px;
            border:1.5px solid var(--border);color:var(--black);
            padding:8px 20px;border-radius:40px;text-decoration:none;
            font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;
            transition:all .2s;background:white;
        }
        .back-btn:hover{background:var(--black);color:white;border-color:var(--black);}

        .breadcrumb{max-width:760px;margin:24px auto 0;padding:0 40px;display:flex;align-items:center;gap:8px;font-size:11px;color:var(--gray);}
        .breadcrumb a{color:var(--gray);text-decoration:none;}
        .breadcrumb a:hover{color:var(--black);}
        .breadcrumb span{opacity:.4;}

        .page-title-wrap{max-width:760px;margin:24px auto 0;padding:0 40px;}
        .page-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:8px;}
        .page-title{font-family:'Playfair Display',serif;font-size:2rem;font-weight:400;color:var(--black);}

        /* SINGLE COLUMN LAYOUT */
        .cart-page{max-width:760px;margin:28px auto 80px;padding:0 40px;}

        /* ITEMS */
        .cart-items{display:flex;flex-direction:column;gap:0;}
        .cart-item{
            background:white;border:1px solid var(--border);border-bottom:none;
            padding:24px;display:grid;
            grid-template-columns:88px 1fr auto;gap:20px;align-items:center;
            transition:background .2s;
        }
        .cart-item:first-child{border-radius:16px 16px 0 0;}
        .cart-item:last-child{border-radius:0 0 16px 16px;border-bottom:1px solid var(--border);}
        .cart-item:only-child{border-radius:16px;border-bottom:1px solid var(--border);}
        .cart-item:hover{background:#fdfaf6;}
        .item-img{width:88px;height:110px;border-radius:12px;overflow:hidden;background:var(--cream2);flex-shrink:0;}
        .item-img img{width:100%;height:100%;object-fit:cover;object-position:top;display:block;}
        .item-cat{font-size:9px;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:4px;}
        .item-name{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;color:var(--black);margin-bottom:8px;line-height:1.2;}
        .item-tags{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px;}
        .item-tag{background:var(--cream2);border:1px solid var(--border);border-radius:20px;padding:3px 10px;font-size:9px;color:var(--brown);}
        .item-price{font-size:15px;font-weight:600;color:var(--black);}
        .item-price-old{font-size:11px;color:var(--gray);text-decoration:line-through;margin-left:6px;}
        .item-actions{display:flex;flex-direction:column;align-items:flex-end;gap:12px;}
        .qty-row{display:flex;align-items:center;border:1.5px solid var(--border);border-radius:40px;overflow:hidden;background:white;}
        .qty-btn{width:36px;height:36px;background:none;border:none;cursor:pointer;font-size:16px;color:var(--black);display:flex;align-items:center;justify-content:center;transition:background .2s;}
        .qty-btn:hover{background:var(--cream2);}
        .qty-val{min-width:32px;text-align:center;font-size:13px;font-weight:500;}
        .remove-btn{font-size:10px;color:var(--gray);letter-spacing:1px;text-transform:uppercase;background:none;border:none;cursor:pointer;transition:color .2s;font-family:'DM Sans',sans-serif;}
        .remove-btn:hover{color:#b91c1c;}

        /* BOTTOM BAR — checkout & clear */
        .cart-bottom{margin-top:20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;}
        .btn-clear{
            padding:10px 24px;background:transparent;color:var(--gray);
            border:1px solid var(--border);border-radius:40px;
            font-family:'DM Sans',sans-serif;font-size:10px;letter-spacing:1.5px;
            text-transform:uppercase;cursor:pointer;transition:all .2s;
        }
        .btn-clear:hover{border-color:#b91c1c;color:#b91c1c;}
        .btn-checkout{
            display:inline-flex;align-items:center;gap:8px;
            background:var(--black);color:white;
            padding:13px 32px;border-radius:40px;
            text-decoration:none;font-family:'DM Sans',sans-serif;
            font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;
            transition:background .25s;border:none;cursor:pointer;
        }
        .btn-checkout:hover{background:var(--brown);}
        .btn-checkout[disabled]{opacity:.4;pointer-events:none;}

        /* KOSONG */
        .cart-empty{background:white;border-radius:16px;border:1px solid var(--border);padding:80px 40px;text-align:center;}
        .cart-empty-title{font-family:'Playfair Display',serif;font-size:22px;margin-bottom:8px;color:var(--black);}
        .cart-empty-desc{font-size:13px;color:var(--gray);margin-bottom:28px;}
        .btn-shop{display:inline-flex;align-items:center;gap:8px;background:var(--black);color:white;padding:13px 32px;border-radius:40px;text-decoration:none;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;transition:opacity .2s;}
        .btn-shop:hover{opacity:.8;}

        .toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--black);color:white;padding:12px 28px;border-radius:40px;font-size:12px;font-weight:500;opacity:0;transition:all .3s;z-index:9999;pointer-events:none;}
        .toast.show{opacity:1;transform:translateX(-50%) translateY(0);}

        @media(max-width:680px){
            .navbar{padding:0 20px;}
            .breadcrumb,.page-title-wrap,.cart-page{padding-left:20px;padding-right:20px;}
            .cart-item{grid-template-columns:72px 1fr;gap:14px;}
            .item-actions{flex-direction:row;align-items:center;grid-column:1/-1;}
            .cart-bottom{flex-direction:column-reverse;align-items:stretch;}
            .btn-checkout,.btn-clear{width:100%;justify-content:center;text-align:center;}
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-back">
        <a href="{{ route('home') }}" class="back-btn">← Lanjut Belanja</a>
    </div>
    <a href="{{ route('home') }}" class="nav-logo">{{ $settings['shop_name'] ?? 'Velorina Collection' }}</a>
    <div></div>{{-- spacer biar logo tetap di tengah --}}
</nav>

<div class="breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <span>/</span>
    <span style="color:var(--black);opacity:1;">Keranjang</span>
</div>

<div class="page-title-wrap">
    <div class="page-eyebrow">Belanja</div>
    <div class="page-title">
        Keranjang Belanja
        <span style="font-size:14px;font-weight:400;color:var(--gray);font-family:'DM Sans',sans-serif;" id="itemCountLabel"></span>
    </div>
</div>

<div class="cart-page">

    @if(count($cart) === 0)
    <div class="cart-empty">
        <svg width="52" height="52" fill="none" stroke="var(--border)" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 16px;display:block;">
            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <path d="M16 10a4 4 0 01-8 0"/>
        </svg>
        <div class="cart-empty-title">Keranjang Masih Kosong</div>
        <p class="cart-empty-desc">Yuk, temukan koleksi busana muslimah premium pilihan kamu!</p>
        <a href="{{ route('home') }}#katalog" class="btn-shop">Mulai Belanja</a>
    </div>

    @else
    <div class="cart-items" id="cartItems">
        @foreach($cart as $key => $item)
        <div class="cart-item" id="item-{{ $loop->index }}" data-key="{{ $key }}" data-idx="{{ $loop->index }}">
            <div class="item-img">
                <img src="{{ $item['gambar'] ?? 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=160&h=200&fit=crop' }}"
                     alt="{{ $item['nama'] }}"
                     onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=160&h=200&fit=crop'">
            </div>
            <div class="item-info">
                <div class="item-cat">{{ $item['kategori'] }}</div>
                <div class="item-name">{{ $item['nama'] }}</div>
                <div class="item-tags">
                    @if(!empty($item['warna']) && $item['warna'] !== '-')
                        <span class="item-tag">{{ $item['warna'] }}</span>
                    @endif
                    <span class="item-tag">Ukuran {{ $item['ukuran'] }}</span>
                </div>
                <div>
                    <span class="item-price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                    @if(!empty($item['harga_coret']))
                        <span class="item-price-old">Rp {{ number_format($item['harga_coret'], 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>
            <div class="item-actions">
                <div class="qty-row">
                    <button class="qty-btn" onclick="updateQty('{{ $key }}', {{ $item['jumlah'] - 1 }}, {{ $loop->index }})">−</button>
                    <span class="qty-val" id="qty-{{ $loop->index }}">{{ $item['jumlah'] }}</span>
                    <button class="qty-btn" onclick="updateQty('{{ $key }}', {{ $item['jumlah'] + 1 }}, {{ $loop->index }})">+</button>
                </div>
                <div style="font-size:13px;font-weight:600;color:var(--black);" id="subtotal-{{ $loop->index }}">
                    Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                </div>
                <button class="remove-btn" onclick="removeItem('{{ $key }}', {{ $loop->index }})">Hapus</button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="cart-bottom">
        <button class="btn-clear" onclick="clearCart()">Kosongkan Keranjang</button>
        <a href="{{ Auth::check() ? route('checkout.cart') : route('login') }}" class="btn-checkout" id="btnCheckout">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 01-8 0"/>
            </svg>
            Lanjut ke Checkout
        </a>
    </div>
    @endif

</div>

<div class="toast" id="toast"></div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let cart = @json($cart);
const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');

function updateLabel() {
    const count = Object.keys(cart).length;
    const label = document.getElementById('itemCountLabel');
    if (label) label.innerText = count > 0 ? `(${count} item)` : '';
}
updateLabel();

function updateQty(key, newQty, idx) {
    if (newQty <= 0) { removeItem(key, idx); return; }

    fetch('{{ route("cart.update") }}', {
        method : 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body   : JSON.stringify({ key, jumlah: newQty }),
    })
    .then(r => r.json())
    .then(() => {
        if (cart[key]) {
            cart[key].jumlah = newQty;
            const qtyEl = document.getElementById('qty-' + idx);
            const subEl = document.getElementById('subtotal-' + idx);
            if (qtyEl) qtyEl.innerText = newQty;
            if (subEl) subEl.innerText = fmt(cart[key].harga * newQty);
            const row = document.getElementById('item-' + idx);
            if (row) {
                const btns = row.querySelectorAll('.qty-btn');
                btns[0].setAttribute('onclick', `updateQty('${key}', ${newQty - 1}, ${idx})`);
                btns[1].setAttribute('onclick', `updateQty('${key}', ${newQty + 1}, ${idx})`);
            }
        }
        updateLabel();
    })
    .catch(() => showToast('Gagal update jumlah'));
}

function removeItem(key, idx) {
    fetch('{{ route("cart.remove") }}', {
        method : 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body   : JSON.stringify({ key }),
    })
    .then(r => r.json())
    .then(() => {
        const el = document.getElementById('item-' + idx);
        if (el) {
            el.style.cssText += 'opacity:0;transform:translateX(20px);transition:all .3s;';
            setTimeout(() => {
                el.remove();
                delete cart[key];
                updateLabel();
                if (Object.keys(cart).length === 0) location.reload();
            }, 300);
        }
        showToast('Item dihapus dari keranjang');
    })
    .catch(() => showToast('Gagal menghapus item'));
}

function clearCart() {
    if (!confirm('Kosongkan semua item dari keranjang?')) return;
    fetch('{{ route("cart.clear") }}', {
        method : 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
    })
    .then(() => location.reload())
    .catch(() => showToast('Gagal mengosongkan keranjang'));
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.innerText = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
}
</script>
</body>
</html>