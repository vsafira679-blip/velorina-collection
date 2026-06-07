<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — @yield('title', 'Dashboard') | Velorina</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
[data-theme="light"]{--bg:#fdf6ee;--bg2:#eddfc8;--bg3:#d9c4a0;--white:#ffffff;--black:#1c1917;--gray:#9c8f82;--border:#e8d5ba;--gold:#c8a97a;--sidebar:#1c1917;--topbar:#ffffff;--card:#ffffff;--card-border:#e8d5ba;--text:#1c1917;--text-sub:#9c8f82;--input-bg:#fdf6ee;--input-border:#e8d5ba;}
[data-theme="dark"]{--bg:#1a1714;--bg2:#252220;--bg3:#2e2b28;--white:#2e2b28;--black:#f5f0ea;--gray:#a89f96;--border:#3d3834;--gold:#c8a97a;--sidebar:#111010;--topbar:#252220;--card:#252220;--card-border:#3d3834;--text:#f5f0ea;--text-sub:#a89f96;--input-bg:#2e2b28;--input-border:#3d3834;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);font-weight:300;transition:background .3s,color .3s;}
.sidebar{position:fixed;left:0;top:0;width:220px;height:100vh;background:var(--sidebar);display:flex;flex-direction:column;z-index:100;}
.sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.07);}
.sidebar-brand-name{font-size:13px;font-weight:500;letter-spacing:5px;text-transform:uppercase;color:#fdf6ee;}
.sidebar-brand-sub{font-size:8px;letter-spacing:3px;color:rgba(253,246,238,.3);margin-top:3px;}
.sidebar-nav{padding:16px 0;flex:1;overflow-y:auto;}
.nav-label{font-size:7.5px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:rgba(253,246,238,.25);padding:10px 20px 6px;}
.nav-link{display:flex;align-items:center;gap:10px;padding:10px 20px;font-size:12px;color:rgba(253,246,238,.5);text-decoration:none;transition:all .2s;border-left:2px solid transparent;}
.nav-link:hover{color:#fdf6ee;background:rgba(255,255,255,.05);}
.nav-link.active{color:#fdf6ee;border-left-color:var(--gold);background:rgba(200,169,122,.1);font-weight:500;}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.06);}
.sidebar-user{font-size:10px;color:rgba(253,246,238,.3);margin-bottom:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.btn-logout{width:100%;padding:8px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:9px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;color:rgba(253,246,238,.45);cursor:pointer;transition:all .2s;}
.btn-logout:hover{background:rgba(192,57,43,.2);color:#e88;border-color:rgba(192,57,43,.3);}
.main{margin-left:220px;min-height:100vh;display:flex;flex-direction:column;}
.topbar{background:var(--topbar);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-left h2{font-size:16px;font-weight:400;color:var(--text);}
.topbar-left p{font-size:11px;color:var(--text-sub);margin-top:1px;}
.topbar-right{display:flex;align-items:center;gap:10px;}
.topbar-date{font-size:10px;color:var(--text-sub);background:var(--bg);border:1px solid var(--border);padding:5px 12px;border-radius:100px;}
.theme-toggle{display:flex;align-items:center;gap:6px;background:var(--bg);border:1px solid var(--border);border-radius:100px;padding:4px 12px;cursor:pointer;font-size:10px;font-weight:500;color:var(--text-sub);transition:all .2s;font-family:'DM Sans',sans-serif;}
.theme-toggle:hover{border-color:var(--gold);color:var(--text);}
.theme-dot{width:14px;height:14px;border-radius:50%;background:var(--gold);flex-shrink:0;}
.content{padding:24px 28px;flex:1;}
.alert{padding:11px 16px;border-radius:9px;font-size:12px;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.alert-success{background:#f0faf2;border:1px solid #b8e0c2;color:#2d7a45;}
.alert-error{background:#fdf0ef;border:1px solid #f5c6c2;color:#c0392b;}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.stat-card{background:var(--card);border:1px solid var(--card-border);border-radius:12px;padding:18px 20px;}
.stat-icon{width:32px;height:32px;border-radius:8px;background:var(--bg2);margin-bottom:12px;}
.stat-label{font-size:8.5px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-sub);margin-bottom:6px;}
.stat-value{font-size:28px;font-weight:300;color:var(--text);line-height:1;}
.stat-note{font-size:10px;color:var(--text-sub);margin-top:4px;}
.card{background:var(--card);border:1px solid var(--card-border);border-radius:12px;overflow:hidden;margin-bottom:20px;}
.card-header{padding:14px 20px;border-bottom:1px solid var(--border);font-size:13px;font-weight:500;color:var(--text);display:flex;align-items:center;justify-content:space-between;}
.card-body{padding:20px;}
table{width:100%;border-collapse:collapse;}
thead th{font-size:8.5px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-sub);padding:10px 16px;text-align:left;background:var(--bg);border-bottom:1px solid var(--border);}
tbody td{padding:12px 16px;font-size:12.5px;color:var(--text);border-bottom:1px solid var(--border);vertical-align:middle;}
tbody tr:last-child td{border-bottom:none;}
tbody tr:hover td{background:var(--bg);}
.prod-img{width:40px;height:52px;object-fit:cover;border-radius:6px;border:1px solid var(--border);}
.badge{display:inline-block;font-size:8.5px;font-weight:500;padding:3px 10px;border-radius:100px;}
.badge-sale{background:#fef3e7;color:#b8620a;border:1px solid #f5d096;}
.badge-new{background:#f0faf2;color:#3a7a4a;border:1px solid #b8e0c2;}
.badge-hot{background:#fef0f0;color:#b83a3a;border:1px solid #f0b8b8;}
.badge-masuk{background:#f0faf2;color:#3a7a4a;border:1px solid #b8e0c2;}
.badge-keluar{background:#fef0f0;color:#b83a3a;border:1px solid #f0b8b8;}
.badge-bestseller{background:#fef3e7;color:#b8620a;border:1px solid #f5d096;}
.btn-primary{display:inline-flex;align-items:center;gap:6px;padding:8px 18px;background:var(--black);color:var(--bg);border:none;border-radius:100px;font-family:'DM Sans',sans-serif;font-size:9.5px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:opacity .2s;text-decoration:none;}
.btn-primary:hover{opacity:.8}
.btn-secondary{display:inline-flex;align-items:center;padding:8px 18px;background:var(--bg2);color:var(--text);border:1px solid var(--border);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:9.5px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary:hover{background:var(--bg3);}
.btn-danger{display:inline-flex;align-items:center;padding:5px 13px;background:transparent;color:#c0392b;border:1.5px solid #f5c6c2;border-radius:100px;font-family:'DM Sans',sans-serif;font-size:9.5px;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-danger:hover{background:#fdf0ef;}
.btn-edit{display:inline-flex;align-items:center;padding:5px 13px;background:transparent;color:var(--text-sub);border:1.5px solid var(--border);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:9.5px;cursor:pointer;transition:all .2s;text-decoration:none;margin-right:4px;}
.btn-edit:hover{border-color:var(--text);color:var(--text);}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-full{grid-column:1/-1;}
.field{display:flex;flex-direction:column;gap:6px;}
.field label{font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-sub);}
.field input,.field select,.field textarea{padding:11px 14px;border:1.5px solid var(--input-border);border-radius:9px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);background:var(--input-bg);outline:none;transition:all .2s;}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--gold);background:var(--card);}
.field textarea{resize:vertical;min-height:90px;}
.form-actions{display:flex;gap:10px;margin-top:8px;grid-column:1/-1;}
.btn-save{padding:11px 28px;background:var(--black);color:var(--bg);border:none;font-family:'DM Sans',sans-serif;font-size:9.5px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;border-radius:100px;transition:opacity .2s;}
.btn-save:hover{opacity:.8}
.stars-input{display:flex;gap:6px;margin-top:4px;}
.stars-input span{font-size:24px;cursor:pointer;color:var(--border);transition:color .15s;line-height:1;}
.stars-input span.active{color:var(--gold);}
@media(max-width:768px){.sidebar{display:none}.main{margin-left:0}.stats-grid{grid-template-columns:1fr 1fr}}
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-name">Velorina</div>
    <div class="sidebar-brand-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.produk') }}" class="nav-link {{ request()->routeIs('admin.produk*') ? 'active' : '' }}">Produk</a>
    <a href="{{ route('admin.kategori') }}" class="nav-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">Kategori</a>
    <a href="{{ route('admin.best-seller') }}" class="nav-link {{ request()->routeIs('admin.best-seller*') ? 'active' : '' }}">Best Seller</a>
    <a href="{{ route('admin.testimoni') }}" class="nav-link {{ request()->routeIs('admin.testimoni*') ? 'active' : '' }}">Testimoni</a>
    <div class="nav-label" style="margin-top:8px;">Keuangan</div>
    <a href="{{ route('admin.keuangan') }}" class="nav-link {{ request()->routeIs('admin.keuangan*') ? 'active' : '' }}">Keuangan</a>
    <div class="nav-label" style="margin-top:8px;">Pengaturan</div>
    <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">Media & Tampilan</a>
    <a href="{{ url('/') }}" target="_blank" class="nav-link">Lihat Website</a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">{{ Auth::user()->email }}</div>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button type="submit" class="btn-logout">Keluar</button>
    </form>
  </div>
</div>
<div class="main">
  <div class="topbar">
    <div class="topbar-left">
      <h2>@yield('title', 'Dashboard')</h2>
      <p>@yield('subtitle', 'Velorina Collection Admin Panel')</p>
    </div>
    <div class="topbar-right">
      <button class="theme-toggle" onclick="toggleTheme()">
        <span class="theme-dot"></span>
        <span id="themeText">Light</span>
      </button>
      <div class="topbar-date">{{ now()->format('d M Y') }}</div>
    </div>
  </div>
  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif
    @yield('content')
  </div>
</div>
<script>
function toggleTheme(){
  const html=document.documentElement;
  const next=html.getAttribute('data-theme')==='light'?'dark':'light';
  html.setAttribute('data-theme',next);
  localStorage.setItem('admin_theme',next);
  document.getElementById('themeText').textContent=next==='dark'?'Dark':'Light';
}
const savedTheme=localStorage.getItem('admin_theme')||'light';
document.documentElement.setAttribute('data-theme',savedTheme);
document.getElementById('themeText').textContent=savedTheme==='dark'?'Dark':'Light';
</script>
</body>
</html>