<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — Velorina</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',sans-serif;background:#fdf6ee;min-height:100vh;display:flex;align-items:center;justify-content:center;}
.card{background:white;border-radius:20px;padding:40px;width:100%;max-width:420px;box-shadow:0 8px 32px rgba(0,0,0,.08);}
.logo{text-align:center;margin-bottom:32px;}
.logo-text{font-size:20px;font-weight:500;letter-spacing:5px;text-transform:uppercase;}
.logo-sub{font-size:9px;letter-spacing:3px;color:#9c8f82;margin-top:2px;}
h2{font-size:22px;font-weight:300;margin-bottom:6px;}
p{font-size:12px;color:#9c8f82;margin-bottom:24px;}
.field{margin-bottom:16px;}
.field label{font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:#9c8f82;display:block;margin-bottom:6px;}
.field input{width:100%;padding:12px 14px;border:1.5px solid #e8d5ba;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:13px;outline:none;transition:border .2s;}
.field input:focus{border-color:#c8a97a;}
.btn{width:100%;padding:13px;background:#1c1917;color:#fdf6ee;border:none;border-radius:100px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;margin-top:8px;}
.btn:hover{opacity:.8}
.error{background:#fdf0ef;border:1px solid #f5c6c2;color:#c0392b;padding:10px 14px;border-radius:8px;font-size:12px;margin-bottom:16px;}
.link-row{text-align:center;margin-top:20px;font-size:12px;color:#9c8f82;}
.link-row a{color:#c8a97a;text-decoration:none;}
.back{display:block;text-align:center;margin-bottom:24px;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#9c8f82;text-decoration:none;}
.back:hover{color:#1c1917;}
</style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-text">Velorina</div>
        <div class="logo-sub">Muslim Collection</div>
    </div>

    <a href="{{ route('home') }}" class="back">← Kembali ke Beranda</a>

    <h2>Masuk</h2>
    <p>Masuk ke akun Velorina kamu</p>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kamu.com" required>
        </div>
        <div class="field">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn">Masuk</button>
    </form>

    <div class="link-row">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</div>
</body>
</html>