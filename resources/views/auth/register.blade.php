<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Velorina Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:#f5f0e8;color:#2c2416;}
        .page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;}
        .wrap{width:100%;max-width:480px;}

        /* NAVBAR mini */
        .topbar{position:relative;text-align:center;margin-bottom:28px;padding:8px 0;}
        .back-btn{position:absolute;left:0;top:50%;transform:translateY(-50%);display:inline-flex;align-items:center;gap:7px;border:1.5px solid #ddd1be;color:#2c2416;padding:7px 16px;border-radius:40px;text-decoration:none;font-size:10px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;transition:all .2s;background:white;}
        .back-btn:hover{background:#2c2416;color:white;border-color:#2c2416;}
        .logo{font-family:'Playfair Display',serif;font-size:15px;letter-spacing:3px;text-transform:uppercase;display:inline-block;}
        .logo a{color:#2c2416;text-decoration:none;}

        .card{width:100%;}
        .card-header{padding:36px 32px 28px;background:#f7f0e6;border-radius:24px 24px 0 0;text-align:center;border-bottom:1px solid #e8dece;}
        .card-header h1{font-family:'Playfair Display',serif;font-size:26px;font-weight:400;margin-bottom:8px;}
        .card-header p{font-size:13px;color:#6f5f4f;line-height:1.75;}
        .card-body{padding:32px;background:white;border-radius:0 0 24px 24px;box-shadow:0 24px 60px rgba(0,0,0,.08);}
        .fgrid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
        .field{margin-bottom:18px;}
        .field.full{grid-column:1/-1;}
        .field label{display:block;font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:#7a6a5f;margin-bottom:8px;}
        .field input{width:100%;padding:13px 16px;border:1.5px solid #ddd1be;border-radius:12px;font-size:14px;color:#2c2416;background:#fcf6ef;outline:none;transition:border-color .2s;font-family:'DM Sans',sans-serif;}
        .field input:focus{border-color:#c6a15b;background:white;}
        .btn{width:100%;padding:14px 16px;background:#2c2416;color:white;border:none;border-radius:12px;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:opacity .2s;font-family:'DM Sans',sans-serif;margin-top:4px;}
        .btn:hover{opacity:.85;}
        .form-footer{margin-top:20px;text-align:center;font-size:12px;color:#7a6a5f;}
        .form-footer a{color:#2c2416;text-decoration:none;font-weight:600;}
        .form-footer a:hover{text-decoration:underline;}
        .alert{margin-bottom:18px;padding:13px 16px;border-radius:12px;background:#fdecea;color:#8a2a2b;font-size:13px;}
        .promo-hint{background:#faf6f0;border:1px solid #e8d8c0;border-radius:14px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;gap:14px;}
        .promo-icon{width:36px;height:36px;background:#f0e8d8;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .promo-icon svg{width:16px;height:16px;stroke:#c6a15b;stroke-width:1.75;fill:none;}
        .promo-text strong{display:block;font-size:12px;font-weight:600;color:#2c2416;letter-spacing:.3px;margin-bottom:2px;}
        .promo-text span{font-size:11px;color:#7a6a5f;}
        .divider{display:flex;align-items:center;gap:12px;margin:20px 0;}
        .divider span{font-size:11px;color:#b5a898;white-space:nowrap;}
        .divider::before,.divider::after{content:'';flex:1;height:1px;background:#e8dece;}
        @media(max-width:480px){.fgrid{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<div class="page">
    <div class="wrap">

        <!-- Topbar: tombol kembali pojok kiri + logo tengah -->
        <div class="topbar">
            <a href="{{ route('home') }}" class="back-btn">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
                Beranda
            </a>
            <div class="logo"><a href="{{ route('home') }}">Velorina Collection</a></div>
        </div>

        <div class="card">
            <div class="card-header">
                <h1>Daftar Akun</h1>
                <p>Buat akun Velorina untuk menyimpan produk favorit dan melakukan pemesanan lebih cepat.</p>
            </div>
            <div class="card-body">

                <div class="promo-hint">
                    <div class="promo-icon">
                        <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    </div>
                    <div class="promo-text">
                        <strong>Diskon 20% untuk Pengguna Baru</strong>
                        <span>Daftar sekarang dan nikmati diskon langsung di pembelian pertama.</span>
                    </div>
                </div>

                @if(session('error'))
                    <div class="alert">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert">
                        {{ $errors->first() }}
                        @if($errors->has('email') && str_contains($errors->first('email'), 'terdaftar'))
                            <br><a href="{{ route('login') }}{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}" style="color:#8a2a2b;font-weight:600;">→ Masuk sekarang</a>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}">
                    @csrf
                    @if(request('redirect'))
                        <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                    @endif
                    <div class="fgrid">
                        <div class="field full">
                            <label for="name">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nama kamu">
                        </div>
                        <div class="field full">
                            <label for="email">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@kamu.com">
                        </div>
                        <div class="field">
                            <label for="password">Kata Sandi</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 6 karakter">
                        </div>
                        <div class="field">
                            <label for="password_confirmation">Konfirmasi Sandi</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi sandi">
                        </div>
                    </div>
                    <button type="submit" class="btn">Buat Akun</button>
                </form>

                <div class="divider"><span>atau</span></div>

                <div class="form-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}">Masuk di sini</a>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>