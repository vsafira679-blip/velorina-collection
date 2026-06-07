<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Saya — Velorina Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{
            --cream:#F5F0E8;--cream2:#EDE6D8;--cream3:#E0D5C2;
            --white:#fff;--black:#2C2416;--brown:#6B4C2A;
            --gray:#8B7E6E;--border:#DDD5C5;--gold:#C6A15B;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--black);font-weight:300;min-height:100vh;}

        /* NAVBAR */
        .navbar{
            position:sticky;top:0;z-index:100;
            background:rgba(245,240,232,.97);backdrop-filter:blur(18px);
            border-bottom:1px solid var(--border);
            padding:0 48px;height:68px;
            display:grid;grid-template-columns:1fr auto 1fr;
            align-items:center;
        }
        .nav-back{justify-self:start;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;letter-spacing:3px;text-transform:uppercase;color:var(--black);text-decoration:none;justify-self:center;}
        .back-btn{display:inline-flex;align-items:center;gap:8px;border:1.5px solid var(--border);color:var(--black);padding:8px 20px;border-radius:40px;text-decoration:none;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;transition:all .2s;background:white;}
        .back-btn:hover{background:var(--black);color:white;border-color:var(--black);}

        /* LAYOUT */
        .page{max-width:1000px;margin:36px auto 80px;padding:0 40px;display:grid;grid-template-columns:260px 1fr;gap:28px;align-items:start;}

        /* SIDEBAR */
        .sidebar{position:sticky;top:88px;}
        .profile-card{background:white;border-radius:20px;border:1px solid var(--border);padding:28px;text-align:center;margin-bottom:16px;}
        .avatar{width:72px;height:72px;border-radius:50%;background:var(--cream2);border:3px solid var(--border);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:28px;color:var(--brown);margin:0 auto 14px;}
        .profile-name{font-family:'Playfair Display',serif;font-size:18px;font-weight:400;margin-bottom:4px;}
        .profile-email{font-size:11px;color:var(--gray);}
        .profile-badge{display:inline-block;margin-top:10px;background:var(--cream2);border:1px solid var(--border);border-radius:20px;padding:4px 14px;font-size:10px;color:var(--brown);letter-spacing:1px;}

        .sidebar-nav{background:white;border-radius:16px;border:1px solid var(--border);overflow:hidden;}
        .sidebar-link{display:flex;align-items:center;gap:12px;padding:14px 20px;font-size:12px;color:var(--gray);text-decoration:none;border-bottom:1px solid var(--border);transition:all .2s;cursor:pointer;background:none;border-left:none;border-right:none;border-top:none;width:100%;font-family:'DM Sans',sans-serif;letter-spacing:.5px;}
        .sidebar-link:last-child{border-bottom:none;}
        .sidebar-link:hover{background:var(--cream2);color:var(--black);}
        .sidebar-link.active{background:var(--cream2);color:var(--black);font-weight:500;}
        .sidebar-link svg{width:16px;height:16px;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:1.75;}

        /* PANEL */
        .panel{background:white;border-radius:20px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px;display:none;}
        .panel.active{display:block;}
        .panel-head{padding:20px 28px;border-bottom:1px solid var(--border);}
        .panel-title{font-family:'Playfair Display',serif;font-size:18px;font-weight:400;}
        .panel-sub{font-size:11px;color:var(--gray);margin-top:3px;}
        .panel-body{padding:24px 28px;}

        /* FORM */
        .fgrid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
        .field{display:flex;flex-direction:column;gap:6px;}
        .field.full{grid-column:1/-1;}
        .field label{font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--gray);}
        .field input{padding:11px 14px;border:1.5px solid var(--border);border-radius:12px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--black);background:var(--cream);outline:none;transition:border-color .2s;width:100%;}
        .field input:focus{border-color:var(--gold);background:white;}
        .field input:disabled{opacity:.5;cursor:not-allowed;}
        .btn-save{padding:12px 32px;background:var(--black);color:white;border:none;border-radius:40px;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:opacity .2s;}
        .btn-save:hover{opacity:.8;}

        /* ALERT */
        .alert{padding:12px 16px;border-radius:12px;font-size:12px;margin-bottom:20px;}
        .alert.success{background:#f0faf3;border:1px solid #b8e0c2;color:#2d7a45;}
        .alert.error{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;}

        /* STATS */
        .stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
        .stat-box{background:var(--cream);border:1px solid var(--border);border-radius:14px;padding:18px;text-align:center;}
        .stat-num{font-family:'Playfair Display',serif;font-size:24px;font-weight:400;color:var(--black);line-height:1;}
        .stat-label{font-size:10px;color:var(--gray);letter-spacing:1px;text-transform:uppercase;margin-top:4px;}

        /* ORDER CARD */
        .order-list{display:flex;flex-direction:column;gap:16px;}
        .order-card{border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:box-shadow .2s;}
        .order-card:hover{box-shadow:0 4px 16px rgba(0,0,0,.07);}

        .order-head{padding:14px 20px;background:var(--cream);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
        .order-nomor{font-family:'Playfair Display',serif;font-size:14px;color:var(--black);}
        .order-date{font-size:10px;color:var(--gray);margin-top:2px;}
        .order-status{font-size:9px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;padding:5px 14px;border-radius:20px;color:white;flex-shrink:0;}

        /* INFO PENERIMA */
        .order-info-row{padding:14px 20px;border-bottom:1px solid var(--border);display:grid;grid-template-columns:repeat(3,1fr);gap:12px;background:#fdfaf6;}
        .order-info-item label{font-size:8px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--gray);display:block;margin-bottom:3px;}
        .order-info-item span{font-size:12px;color:var(--black);}

        /* DETAIL PRODUK */
        .order-products{padding:16px 20px;}
        .order-product-item{display:flex;gap:14px;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);}
        .order-product-item:last-child{border-bottom:none;padding-bottom:0;}
        .order-product-item:first-child{padding-top:0;}
        .prod-img{width:56px;height:70px;border-radius:10px;overflow:hidden;background:var(--cream2);flex-shrink:0;}
        .prod-img img{width:100%;height:100%;object-fit:cover;object-position:top;display:block;}
        .prod-info{flex:1;}
        .prod-name{font-size:14px;font-weight:500;color:var(--black);margin-bottom:4px;}
        .prod-tags{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:4px;}
        .prod-tag{background:var(--cream2);border:1px solid var(--border);border-radius:20px;padding:2px 10px;font-size:9px;color:var(--brown);}
        .prod-qty{font-size:11px;color:var(--gray);}
        .prod-price{font-size:14px;font-weight:600;color:var(--black);text-align:right;flex-shrink:0;}

        /* ORDER FOOTER */
        .order-footer{padding:14px 20px;background:var(--cream);border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;}
        .order-footer-left{font-size:11px;color:var(--gray);}
        .order-footer-right{text-align:right;}
        .order-total-label{font-size:10px;color:var(--gray);text-transform:uppercase;letter-spacing:1px;}
        .order-total-val{font-family:'Playfair Display',serif;font-size:18px;color:var(--black);}

        /* CATATAN */
        .order-catatan{padding:10px 20px;font-size:11px;color:var(--gray);font-style:italic;border-top:1px solid var(--border);}

        .order-empty{text-align:center;padding:60px 20px;color:var(--gray);}
        .order-empty-title{font-family:'Playfair Display',serif;font-size:18px;color:var(--black);margin-bottom:8px;}

        @media(max-width:768px){
            .navbar{padding:0 20px;}
            .page{grid-template-columns:1fr;padding:0 20px;}
            .sidebar{position:static;}
            .fgrid{grid-template-columns:1fr;}
            .stats-row{grid-template-columns:repeat(3,1fr);}
            .order-info-row{grid-template-columns:1fr;}
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-back">
        <a href="{{ route('home') }}" class="back-btn">← Beranda</a>
    </div>
    <a href="{{ route('home') }}" class="nav-logo">{{ $settings['shop_name'] ?? 'Velorina Collection' }}</a>
    <div></div>
</nav>

<div class="page">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="profile-card">
            <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="profile-name">{{ $user->name }}</div>
            <div class="profile-email">{{ $user->email }}</div>
            <div class="profile-badge">Pelanggan</div>
        </div>
        <div class="sidebar-nav">
            <button class="sidebar-link active" onclick="showPanel('pesanan', this)">
                <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/></svg>
                Riwayat Pesanan
            </button>
            <button class="sidebar-link" onclick="showPanel('profil', this)">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Edit Profil
            </button>
            <button class="sidebar-link" onclick="showPanel('password', this)">
                <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                Ganti Password
            </button>
            <a href="{{ route('logout') }}" class="sidebar-link"
               onclick="event.preventDefault();document.getElementById('logoutForm').submit();">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </a>
        </div>
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
    </div>

    {{-- MAIN --}}
    <div class="main">

        {{-- PANEL: RIWAYAT PESANAN --}}
        <div class="panel active" id="panel-pesanan">
            <div class="panel-head">
                <div class="panel-title">Riwayat Pesanan</div>
                <div class="panel-sub">Semua pesanan yang pernah kamu lakukan</div>
            </div>
            <div class="panel-body">

                @php
                    $totalPesanan   = $pesanans->count();
                    $totalBelanja   = $pesanans->sum('total');
                    $pesananSelesai = $pesanans->where('status', 'completed')->count();
                @endphp

                <div class="stats-row">
                    <div class="stat-box">
                        <div class="stat-num">{{ $totalPesanan }}</div>
                        <div class="stat-label">Total Pesanan</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-num">{{ $pesananSelesai }}</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-num" style="font-size:14px;">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
                        <div class="stat-label">Total Belanja</div>
                    </div>
                </div>

                @if($pesanans->count() > 0)
                <div class="order-list">
                    @foreach($pesanans as $p)
                    @php
                        $statusColor = match($p->status) {
                            'pending'    => '#C6A15B',
                            'processing' => '#3B82F6',
                            'completed'  => '#2d7a45',
                            'cancelled'  => '#b91c1c',
                            default      => '#8B7E6E',
                        };
                        $statusLabel = match($p->status) {
                            'pending'    => 'Menunggu Konfirmasi',
                            'processing' => 'Diproses',
                            'completed'  => 'Selesai',
                            'cancelled'  => 'Dibatalkan',
                            default      => ucfirst($p->status),
                        };
                    @endphp
                    <div class="order-card">

                        {{-- Header --}}
                        <div class="order-head">
                            <div>
                                <div class="order-nomor">{{ $p->nomor_pesanan ?? '#'.str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="order-date">{{ $p->created_at->format('d M Y, H:i') }}</div>
                            </div>
                            <span class="order-status" style="background:{{ $statusColor }};">{{ $statusLabel }}</span>
                        </div>

                        {{-- Info Penerima --}}
                        <div class="order-info-row">
                            <div class="order-info-item">
                                <label>Penerima</label>
                                <span>{{ $p->nama_penerima ?? $p->nama ?? '-' }}</span>
                            </div>
                            <div class="order-info-item">
                                <label>Kota Tujuan</label>
                                <span>{{ $p->kota ?? '-' }}</span>
                            </div>
                            <div class="order-info-item">
                                <label>Metode Bayar</label>
                                <span>{{ $p->ekspedisi ?? '-' }}</span>
                            </div>
                            <div class="order-info-item" style="grid-column:1/-1;">
                                <label>Alamat</label>
                                <span>{{ $p->alamat ?? '-' }}</span>
                            </div>
                        </div>

                        {{-- Detail Produk --}}
                        <div class="order-products">
                            @if($p->details && $p->details->count() > 0)
                                @foreach($p->details as $d)
                                <div class="order-product-item">
                                    <div class="prod-img">
                                        <img src="{{ $d->gambar ?? 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=100&h=120&fit=crop' }}"
                                             alt="{{ $d->nama_produk }}"
                                             onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=100&h=120&fit=crop'">
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-name">{{ $d->nama_produk }}</div>
                                        <div class="prod-tags">
                                            @if($d->ukuran && $d->ukuran !== '-') <span class="prod-tag">Ukuran {{ $d->ukuran }}</span> @endif
                                            @if($d->warna && $d->warna !== '-') <span class="prod-tag">{{ $d->warna }}</span> @endif
                                            <span class="prod-tag">{{ $d->jumlah }} pcs</span>
                                        </div>
                                        <div class="prod-qty">Rp {{ number_format($d->harga, 0, ',', '.') }} / pcs</div>
                                    </div>
                                    <div class="prod-price">Rp {{ number_format($d->harga * $d->jumlah, 0, ',', '.') }}</div>
                                </div>
                                @endforeach
                            @else
                                <p style="font-size:12px;color:var(--gray);padding:8px 0;">Detail produk tidak tersedia.</p>
                            @endif
                        </div>

                        {{-- Catatan --}}
                        @if($p->catatan)
                        <div class="order-catatan">Catatan: {{ $p->catatan }}</div>
                        @endif

                        {{-- Footer total --}}
                        <div class="order-footer">
                            <div class="order-footer-left">
                                @if($p->diskon > 0)
                                    <span>Subtotal: Rp {{ number_format($p->subtotal, 0, ',', '.') }}</span>
                                    &nbsp;·&nbsp;
                                    <span style="color:#2d7a45;">Diskon: -Rp {{ number_format($p->diskon, 0, ',', '.') }}</span>
                                @else
                                    <span>{{ $p->details->count() ?? 0 }} produk</span>
                                @endif
                            </div>
                            <div class="order-footer-right">
                                <div class="order-total-label">Total</div>
                                <div class="order-total-val">Rp {{ number_format($p->total, 0, ',', '.') }}</div>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>

                @else
                <div class="order-empty">
                    <svg width="48" height="48" fill="none" stroke="var(--border)" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 16px;display:block;">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        <rect x="9" y="3" width="6" height="4" rx="2"/>
                    </svg>
                    <div class="order-empty-title">Belum Ada Pesanan</div>
                    <p style="font-size:12px;margin-bottom:20px;">Yuk mulai belanja koleksi busana muslimah premium Velorina!</p>
                    <a href="{{ route('home') }}#katalog"
                       style="display:inline-flex;align-items:center;gap:8px;background:var(--black);color:white;padding:12px 28px;border-radius:40px;text-decoration:none;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;">
                        Mulai Belanja
                    </a>
                </div>
                @endif

            </div>
        </div>

        {{-- PANEL: EDIT PROFIL --}}
        <div class="panel" id="panel-profil">
            <div class="panel-head">
                <div class="panel-title">Edit Profil</div>
                <div class="panel-sub">Perbarui informasi akun kamu</div>
            </div>
            <div class="panel-body">
                @if(session('success'))
                    <div class="alert success">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PUT')
                    <div class="fgrid">
                        <div class="field">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')<span style="font-size:11px;color:#b91c1c;">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')<span style="font-size:11px;color:#b91c1c;">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label>No WhatsApp</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp ?? '') }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="field">
                            <label>Role</label>
                            <input type="text" value="{{ ucfirst($user->role ?? 'user') }}" disabled>
                        </div>
                    </div>
                    <button type="submit" class="btn-save">Simpan Perubahan</button>
                </form>
            </div>
        </div>

        {{-- PANEL: GANTI PASSWORD --}}
        <div class="panel" id="panel-password">
            <div class="panel-head">
                <div class="panel-title">Ganti Password</div>
                <div class="panel-sub">Pastikan password baru minimal 6 karakter</div>
            </div>
            <div class="panel-body">
                @if(session('success_password'))
                    <div class="alert success">{{ session('success_password') }}</div>
                @endif
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf @method('PUT')
                    <div class="fgrid">
                        <div class="field full">
                            <label>Password Lama</label>
                            <input type="password" name="current_password" required>
                            @error('current_password')<span style="font-size:11px;color:#b91c1c;">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label>Password Baru</label>
                            <input type="password" name="password" required>
                            @error('password')<span style="font-size:11px;color:#b91c1c;">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-save">Update Password</button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
function showPanel(name, el) {
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
    document.getElementById('panel-' + name).classList.add('active');
    if (el) el.classList.add('active');
}

@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.querySelector('[onclick*="profil"]');
        showPanel('profil', btn);
    });
@elseif(session('success_password'))
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.querySelector('[onclick*="password"]');
        showPanel('password', btn);
    });
@endif

// Buka tab dari URL query
const tab = new URLSearchParams(window.location.search).get('tab');
if (tab) {
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.querySelector(`[onclick*="${tab}"]`);
        showPanel(tab, btn);
    });
}
</script>
</body>
</html>