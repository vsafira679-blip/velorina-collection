<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout — Velorina Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{
            --cream:#F5EFE6;--cream2:#EDE4D8;--cream3:#E2D5C3;
            --white:#fff;--brown-dark:#3D2314;--brown:#6B3F2A;
            --gray:#9E8C7E;--border:#DDD0BC;--gold:#C6A96B;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--brown-dark);min-height:100vh;}

        .navbar{background:rgba(245,239,230,.97);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:0 60px;height:72px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:15px;font-weight:500;letter-spacing:2px;color:var(--brown-dark);text-decoration:none;text-align:center;}
        .nav-back{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--gray);text-decoration:none;display:flex;align-items:center;gap:6px;border:1px solid var(--border);padding:8px 18px;border-radius:100px;background:white;transition:all .2s;justify-self:start;}
        .nav-back:hover{background:var(--brown-dark);color:white;border-color:var(--brown-dark);}
        .nav-spacer{justify-self:end;}

        /* STEPS */
        .steps-wrap{background:white;border-bottom:1px solid var(--border);padding:20px 0;}
        .steps{display:flex;align-items:center;justify-content:center;max-width:480px;margin:0 auto;padding:0 20px;}
        .step{display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;}
        .step-line{flex:1;height:1.5px;background:var(--border);margin-bottom:22px;}
        .step-line.done{background:var(--brown-dark);}
        .step-circle{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;border:2px solid var(--border);background:white;color:var(--gray);transition:all .3s;}
        .step.done .step-circle{background:var(--brown-dark);border-color:var(--brown-dark);color:white;}
        .step.active .step-circle{background:var(--brown-dark);border-color:var(--brown-dark);color:white;box-shadow:0 0 0 4px rgba(61,35,20,.12);}
        .step-label{font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:var(--gray);}
        .step.active .step-label,.step.done .step-label{color:var(--brown-dark);font-weight:600;}

        /* MAIN */
        .main{max-width:1000px;margin:32px auto 80px;padding:0 40px;display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;}

        /* ALERT */
        #alertBox{display:none;background:#fff0f0;border:1px solid #f8c8c8;color:#b91c1c;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:13px;}

        /* CARD */
        .card{background:white;border-radius:20px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px;}
        .card:last-child{margin-bottom:0;}
        .card-head{padding:18px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;}
        .card-num{width:28px;height:28px;border-radius:50%;background:var(--brown-dark);color:var(--cream);font-size:11px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .card-title{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;}
        .card-body{padding:20px 24px;}

        /* ITEM ROW */
        .item-row{display:flex;gap:16px;padding:14px 0;border-bottom:1px solid var(--border);}
        .item-row:last-child{border-bottom:none;padding-bottom:0;}
        .item-row:first-child{padding-top:0;}
        .item-img{width:68px;height:84px;border-radius:12px;overflow:hidden;background:var(--cream2);flex-shrink:0;}
        .item-img img{width:100%;height:100%;object-fit:cover;object-position:top;}
        .item-detail{flex:1;}
        .item-cat{font-size:8px;color:var(--gray);letter-spacing:2px;text-transform:uppercase;margin-bottom:3px;}
        .item-name{font-family:'Playfair Display',serif;font-size:15px;color:var(--brown-dark);margin-bottom:8px;line-height:1.2;}
        .item-tags{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:6px;}
        .item-tag{background:var(--cream2);border:1px solid var(--border);border-radius:20px;padding:3px 10px;font-size:9px;color:var(--brown);}
        .item-qty{font-size:11px;color:var(--gray);}
        .item-price{font-size:15px;font-weight:600;white-space:nowrap;align-self:center;}

        /* FORM */
        .fgrid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
        .field{display:flex;flex-direction:column;gap:6px;}
        .field.full{grid-column:1/-1;}
        .field label{font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--gray);}
        .field input,.field textarea,.field select{padding:11px 14px;border:1.5px solid var(--border);border-radius:12px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--brown-dark);background:var(--cream);outline:none;transition:border .2s;width:100%;}
        .field input:focus,.field textarea:focus,.field select:focus{border-color:var(--gold);background:white;}
        .field textarea{resize:vertical;min-height:80px;}

        /* ONGKIR INFO BOX */
        .ongkir-box{padding:12px 16px;border-radius:12px;font-size:13px;line-height:1.6;margin-top:2px;}
        .ongkir-box.gratis{background:#f0faf3;border:1px solid #b8e0c2;color:#2d7a45;}
        .ongkir-box.konfirmasi{background:#fef9ec;border:1px solid #f0d080;color:#7a5c00;}

        /* SUMMARY */
        .sum-card{background:white;border-radius:20px;border:1px solid var(--border);position:sticky;top:24px;overflow:hidden;}
        .sum-head{padding:18px 24px;border-bottom:1px solid var(--border);}
        .sum-title{font-family:'Playfair Display',serif;font-size:16px;}
        .sum-body{padding:20px 24px;}
        .sum-mini{font-size:12px;color:var(--gray);margin-bottom:4px;display:flex;justify-content:space-between;}
        .sum-mini span:last-child{color:var(--brown-dark);}
        .sum-divider{height:1px;background:var(--border);margin:14px 0;}
        .sum-row{display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px;color:var(--gray);}
        .sum-row.green{color:#2d7a45;}
        .sum-row.kuning{color:#7a5c00;}
        .sum-row.diskon{color:#c05621;}
        .sum-total{display:flex;justify-content:space-between;font-family:'Playfair Display',serif;font-size:22px;color:var(--brown-dark);}
        .diskon-badge{background:#f0faf3;border:1px solid #b8e0c2;border-radius:12px;padding:10px 14px;margin-bottom:14px;font-size:12px;color:#2d7a45;line-height:1.6;}
        .btn-wa{width:100%;margin-top:20px;padding:16px;background:#25d366;color:white;border:none;border-radius:100px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;transition:all .25s;}
        .btn-wa:hover:not(:disabled){background:#128C7E;box-shadow:0 8px 20px rgba(37,211,102,.3);}
        .btn-wa:disabled{opacity:.7;cursor:not-allowed;}
        .btn-wa svg{width:18px;height:18px;fill:currentColor;flex-shrink:0;}
        .sum-note{font-size:10px;color:var(--gray);text-align:center;margin-top:10px;line-height:1.7;}

        .order-success{display:none;background:#f0faf3;border:1px solid #b8e0c2;border-radius:12px;padding:14px 18px;margin-top:16px;text-align:center;}
        .order-success .order-num{font-family:'Playfair Display',serif;font-size:18px;color:#2d7a45;font-weight:500;}
        .order-success p{font-size:12px;color:#2d7a45;margin-top:4px;}

        @keyframes spin{to{transform:rotate(360deg)}}
        .spin{animation:spin .8s linear infinite;fill:none !important;stroke:white;}

        @media(max-width:800px){
            .main{grid-template-columns:1fr;padding:0 20px 60px;}
            .navbar{padding:0 20px;}
            .sum-card{position:static;}
        }
        @media(max-width:480px){.fgrid{grid-template-columns:1fr;}}
    </style>
</head>
<body>

<nav class="navbar">
    <a href="javascript:history.back()" class="nav-back">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Kembali
    </a>
    <a href="{{ route('home') }}" class="nav-logo">Velorina Collection</a>
    <div class="nav-spacer"></div>
</nav>

{{-- STEPS --}}
<div class="steps-wrap">
    <div class="steps">
        <div class="step done">
            <div class="step-circle">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div class="step-label">Pilih Produk</div>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <div class="step-circle">2</div>
            <div class="step-label">Checkout</div>
        </div>
        <div class="step-line" id="stepLine2"></div>
        <div class="step" id="step3">
            <div class="step-circle" id="step3Circle">3</div>
            <div class="step-label">Konfirmasi WA</div>
        </div>
    </div>
</div>

<div class="main">

    {{-- KIRI --}}
    <div>
        <div id="alertBox"></div>

        {{-- Produk --}}
        <div class="card">
            <div class="card-head">
                <div class="card-num">1</div>
                <div class="card-title">Produk Dipesan</div>
            </div>
            <div class="card-body">
                @forelse($items as $item)
                <div class="item-row">
                    <div class="item-img">
                        <img src="{{ $item['gambar'] ?? '' }}"
                             alt="{{ $item['nama'] }}"
                             onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=150&h=200&fit=crop'">
                    </div>
                    <div class="item-detail">
                        <div class="item-cat">{{ $item['kategori'] }}</div>
                        <div class="item-name">{{ $item['nama'] }}</div>
                        <div class="item-tags">
                            @if(!empty($item['ukuran']) && $item['ukuran'] !== '-')
                                <span class="item-tag">Ukuran {{ $item['ukuran'] }}</span>
                            @endif
                            @if(!empty($item['warna']) && $item['warna'] !== '-')
                                <span class="item-tag">{{ $item['warna'] }}</span>
                            @endif
                        </div>
                        <div class="item-qty">{{ $item['jumlah'] }} pcs x Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                    </div>
                    <div class="item-price">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</div>
                </div>
                @empty
                <p style="color:var(--gray);font-size:13px;">Tidak ada produk.</p>
                @endforelse
            </div>
        </div>

        {{-- Form --}}
        <div class="card">
            <div class="card-head">
                <div class="card-num">2</div>
                <div class="card-title">Info Penerima</div>
            </div>
            <div class="card-body">
                <div class="fgrid">
                    <div class="field">
                        <label>Nama Lengkap *</label>
                        <input type="text" id="buyerName"
                               value="{{ Auth::user()->name ?? '' }}"
                               placeholder="Nama penerima">
                    </div>
                    <div class="field">
                        <label>No. WhatsApp *</label>
                        <input type="text" id="buyerPhone"
                               value="{{ Auth::user()->no_hp ?? '' }}"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    {{-- Dropdown Kota --}}
                    <div class="field full">
                        <label>Kota / Kabupaten Tujuan *</label>
                        <select id="buyerKota" onchange="hitungOngkir()">
                            <option value="">-- Pilih Kota Tujuan --</option>
                            <option value="Jepara">Kabupaten Jepara</option>
                            <optgroup label="Jawa Tengah">
                                <option value="Semarang">Kota Semarang</option>
                                <option value="Kudus">Kabupaten Kudus</option>
                                <option value="Demak">Kabupaten Demak</option>
                                <option value="Pati">Kabupaten Pati</option>
                                <option value="Rembang">Kabupaten Rembang</option>
                                <option value="Blora">Kabupaten Blora</option>
                                <option value="Grobogan">Kabupaten Grobogan</option>
                                <option value="Kendal">Kabupaten Kendal</option>
                                <option value="Batang">Kabupaten Batang</option>
                                <option value="Pekalongan">Kota/Kab Pekalongan</option>
                                <option value="Pemalang">Kabupaten Pemalang</option>
                                <option value="Tegal">Kota/Kab Tegal</option>
                                <option value="Brebes">Kabupaten Brebes</option>
                                <option value="Magelang">Kota/Kab Magelang</option>
                                <option value="Boyolali">Kabupaten Boyolali</option>
                                <option value="Klaten">Kabupaten Klaten</option>
                                <option value="Solo">Kota Solo</option>
                                <option value="Sukoharjo">Kabupaten Sukoharjo</option>
                                <option value="Wonogiri">Kabupaten Wonogiri</option>
                                <option value="Karanganyar">Kabupaten Karanganyar</option>
                                <option value="Sragen">Kabupaten Sragen</option>
                                <option value="Temanggung">Kabupaten Temanggung</option>
                                <option value="Wonosobo">Kabupaten Wonosobo</option>
                                <option value="Purworejo">Kabupaten Purworejo</option>
                                <option value="Kebumen">Kabupaten Kebumen</option>
                                <option value="Cilacap">Kabupaten Cilacap</option>
                                <option value="Banyumas">Kabupaten Banyumas</option>
                                <option value="Purbalingga">Kabupaten Purbalingga</option>
                                <option value="Banjarnegara">Kabupaten Banjarnegara</option>
                            </optgroup>
                            <optgroup label="Jawa Timur">
                                <option value="Surabaya">Kota Surabaya</option>
                                <option value="Malang">Kota/Kab Malang</option>
                                <option value="Sidoarjo">Kabupaten Sidoarjo</option>
                                <option value="Gresik">Kabupaten Gresik</option>
                                <option value="Lamongan">Kabupaten Lamongan</option>
                                <option value="Bojonegoro">Kabupaten Bojonegoro</option>
                                <option value="Tuban">Kabupaten Tuban</option>
                            </optgroup>
                            <optgroup label="Jawa Barat dan Jakarta">
                                <option value="Jakarta">DKI Jakarta</option>
                                <option value="Bandung">Kota/Kab Bandung</option>
                                <option value="Bekasi">Kota/Kab Bekasi</option>
                                <option value="Depok">Kota Depok</option>
                                <option value="Bogor">Kota/Kab Bogor</option>
                                <option value="Tangerang">Kota/Kab Tangerang</option>
                            </optgroup>
                            <optgroup label="Lainnya">
                                <option value="Yogyakarta">DI Yogyakarta</option>
                                <option value="Luar Pulau Jawa">Luar Pulau Jawa</option>
                                <option value="Lainnya">Kota Lainnya</option>
                            </optgroup>
                        </select>
                    </div>

                    {{-- Info ongkir --}}
                    <div class="field full" id="ongkirInfoWrap" style="display:none;">
                        <div id="ongkirBox" class="ongkir-box"></div>
                    </div>

                    <div class="field full">
                        <label>Alamat Lengkap *</label>
                        <textarea id="buyerAddress"
                                  placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan"></textarea>
                    </div>
                    <div class="field">
                        <label>Metode Pembayaran</label>
                        <select id="ekspedisi">
                            <option value="Transfer BRI">Transfer BRI</option>
                            <option value="Transfer BNI">Transfer BNI</option>
                            <option value="Transfer BCA">Transfer BCA</option>
                            <option value="Transfer Mandiri">Transfer Mandiri</option>
                            <option value="DANA">DANA</option>
                            <option value="SeaBank">SeaBank</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Catatan (opsional)</label>
                        <input type="text" id="buyerNote" placeholder="cth: Dibungkus rapi">
                    </div>
                </div>
            </div>
        </div>

        <div class="order-success" id="orderSuccess">
            <div class="order-num" id="orderNum"></div>
            <p>Pesanan tersimpan! Mengarahkan ke riwayat pesanan...</p>
        </div>
    </div>

    {{-- KANAN --}}
    <div class="sum-card">
        <div class="sum-head">
            <div class="sum-title">Ringkasan Pembayaran</div>
        </div>
        <div class="sum-body">

            @if($diskon > 0)
            <div class="diskon-badge">
                <strong>{{ $diskonLabel }}</strong><br>
                Hemat Rp {{ number_format($diskon, 0, ',', '.') }}!
            </div>
            @endif

            @foreach($items as $item)
            <div class="sum-mini">
                <span>{{ Str::limit($item['nama'], 22) }} x{{ $item['jumlah'] }}</span>
                <span>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
            </div>
            @endforeach

            <div class="sum-divider"></div>

            <div class="sum-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            @if($diskon > 0)
            <div class="sum-row diskon">
                <span>Diskon</span>
                <span>- Rp {{ number_format($diskon, 0, ',', '.') }}</span>
            </div>
            @endif

            {{-- Ongkir dinamis --}}
            <div class="sum-row" id="ongkirRow">
                <span>Ongkir</span>
                <span id="ongkirNilai" style="color:var(--gray);font-style:italic;">Pilih kota dulu</span>
            </div>

            <div class="sum-divider"></div>

            <div class="sum-total">
                <span>Total</span>
                <span id="sumTotalEl">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <p style="font-size:10px;color:var(--gray);margin-top:6px;text-align:right;font-style:italic;" id="totalNote"></p>

            <button class="btn-wa" id="btnWA" onclick="pesanWA()">
                <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.563 4.14 1.535 5.876L0 24l6.273-1.51A11.954 11.954 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.031-1.391l-.36-.214-3.733.897.937-3.623-.234-.372A9.764 9.764 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182c5.43 0 9.818 4.388 9.818 9.818 0 5.43-4.388 9.818-9.818 9.818z"/></svg>
                Pesan via WhatsApp
            </button>

            <div class="sum-note">
                Pesanan dikirim ke WhatsApp Velorina<br>
                Tim kami akan merespons segera
            </div>
        </div>
    </div>
</div>

<script>
const waNumber    = '{{ preg_replace("/[^0-9]/", "", $settings["shop_whatsapp"] ?? "6281221289047") }}';
const items       = @json(array_values($items));
const baseTotal   = {{ $total }};
const diskon      = {{ $diskon }};
const diskonLabel = @json($diskonLabel ?? '');
const subtotal    = {{ $subtotal }};
const csrfToken   = document.querySelector('meta[name="csrf-token"]').content;
const fmt         = n => 'Rp ' + Number(n).toLocaleString('id-ID');

let isJepara = false;

const waButtonHTML = `
    <svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:white;flex-shrink:0">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.563 4.14 1.535 5.876L0 24l6.273-1.51A11.954 11.954 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.031-1.391l-.36-.214-3.733.897.937-3.623-.234-.372A9.764 9.764 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182c5.43 0 9.818 4.388 9.818 9.818 0 5.43-4.388 9.818-9.818 9.818z"/>
    </svg>
    Pesan via WhatsApp`;

/* ── HITUNG ONGKIR ─────────────────────────────────── */
function hitungOngkir() {
    const kota    = document.getElementById('buyerKota').value;
    const box     = document.getElementById('ongkirBox');
    const wrap    = document.getElementById('ongkirInfoWrap');
    const nilaiEl = document.getElementById('ongkirNilai');
    const noteEl  = document.getElementById('totalNote');

    if (!kota) {
        wrap.style.display      = 'none';
        nilaiEl.innerText       = 'Pilih kota dulu';
        nilaiEl.style.color     = 'var(--gray)';
        nilaiEl.style.fontStyle = 'italic';
        noteEl.innerText        = '';
        isJepara = false;
        return;
    }

    wrap.style.display = 'block';

    if (kota === 'Jepara') {
        isJepara                = true;
        box.className           = 'ongkir-box gratis';
        box.innerHTML           = '<strong>Gratis Ongkir</strong> — Pengiriman ke area Kabupaten Jepara tidak dikenakan biaya tambahan.';
        nilaiEl.innerText       = 'Gratis';
        nilaiEl.style.color     = '#2d7a45';
        nilaiEl.style.fontStyle = 'normal';
        noteEl.innerText        = '';
    } else {
        isJepara                = false;
        box.className           = 'ongkir-box konfirmasi';
        box.innerHTML           = '<strong>Ongkir dikonfirmasi admin via WhatsApp.</strong><br>Tim Velorina akan menginformasikan biaya ongkir ke ' + kota + ' setelah pesanan masuk.';
        nilaiEl.innerText       = 'Dikonfirmasi admin';
        nilaiEl.style.color     = '#7a5c00';
        nilaiEl.style.fontStyle = 'normal';
        noteEl.innerText        = '+ ongkir (dikonfirmasi via WA)';
    }
}

/* ── PESAN WA ──────────────────────────────────────── */
async function pesanWA() {
    const nama      = document.getElementById('buyerName').value.trim();
    const phone     = document.getElementById('buyerPhone').value.trim();
    const kota      = document.getElementById('buyerKota').value;
    const alamat    = document.getElementById('buyerAddress').value.trim();
    const ekspedisi = document.getElementById('ekspedisi').value;
    const catatan   = document.getElementById('buyerNote').value.trim();

    // Validasi
    if (!nama)   { showAlert('Mohon isi nama penerima!');     document.getElementById('buyerName').focus();    return; }
    if (!phone)  { showAlert('Mohon isi nomor WhatsApp!');    document.getElementById('buyerPhone').focus();   return; }
    if (!kota)   { showAlert('Mohon pilih kota tujuan!');     document.getElementById('buyerKota').focus();    return; }
    if (!alamat) { showAlert('Mohon isi alamat lengkap!');    document.getElementById('buyerAddress').focus(); return; }

    // Loading state
    const btn = document.getElementById('btnWA');
    btn.disabled  = true;
    btn.innerHTML = `<svg class="spin" width="18" height="18" viewBox="0 0 24 24" stroke="white" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Menyimpan pesanan...`;

    try {
        const res = await fetch('{{ route("pesanan.store") }}', {
            method : 'POST',
            headers: {
                'Content-Type' : 'application/json',
                'Accept'       : 'application/json',
                'X-CSRF-TOKEN' : csrfToken,
            },
            body: JSON.stringify({ nama, no_hp: phone, alamat, kota, ekspedisi, catatan }),
        });

        const data = await res.json();

        if (!data.success) {
            showAlert(data.message || 'Gagal menyimpan pesanan. Silakan coba lagi.');
            btn.disabled  = false;
            btn.innerHTML = waButtonHTML;
            return;
        }

        // ── Susun pesan WhatsApp ─────────────────────────
        let msg = `Assalamualaikum Velorina Collection\n\n`;
        msg += `*No. Pesanan: ${data.nomor_pesanan}*\n\n`;
        msg += `*Data Pemesan*\n`;
        msg += `Nama         : ${nama}\n`;
        msg += `WA           : ${phone}\n`;
        msg += `Kota Tujuan  : ${kota}\n`;
        msg += `Alamat       : ${alamat}\n`;
        msg += `Metode Bayar : ${ekspedisi}\n`;
        if (catatan) msg += `Catatan      : ${catatan}\n`;

        msg += `\n*Detail Pesanan*\n`;
        items.forEach((item, i) => {
            msg += `\n${i+1}. ${item.nama}\n`;
            if (item.ukuran && item.ukuran !== '-') msg += `   Ukuran : ${item.ukuran}\n`;
            if (item.warna  && item.warna  !== '-') msg += `   Warna  : ${item.warna}\n`;
            msg += `   Jumlah : ${item.jumlah} pcs\n`;
            msg += `   Harga  : ${fmt(item.harga * item.jumlah)}\n`;
        });

        msg += `\n*Rincian Harga*\n`;
        msg += `Subtotal     : ${fmt(subtotal)}\n`;
        if (diskon > 0) msg += `${diskonLabel} : - ${fmt(diskon)}\n`;

        if (isJepara) {
            msg += `Ongkir       : Gratis (area Kabupaten Jepara)\n`;
            msg += `*TOTAL       : ${fmt(baseTotal)}*\n`;
        } else {
            msg += `Ongkir       : Mohon dikonfirmasi (tujuan ${kota})\n`;
            msg += `*TOTAL       : ${fmt(baseTotal)} + ongkir*\n`;
        }

        msg += `\nMohon konfirmasi ketersediaan stok dan info pembayaran.\nTerima kasih 🙏`;

        // Format nomor WA
        let nomor = waNumber.replace(/[^0-9]/g, '');
        if (nomor.startsWith('0')) nomor = '62' + nomor.slice(1);
        if (!nomor.startsWith('62')) nomor = '62' + nomor;

        // Step 3 done
        document.getElementById('step3').classList.add('done');
        document.getElementById('stepLine2').classList.add('done');
        document.getElementById('step3Circle').innerHTML = `<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`;

        // Buka WhatsApp
        window.open(`https://wa.me/${nomor}?text=${encodeURIComponent(msg)}`, '_blank');

        // Tampilkan success box
        const successBox = document.getElementById('orderSuccess');
        document.getElementById('orderNum').textContent = 'No. Pesanan: ' + data.nomor_pesanan;
        successBox.style.display = 'block';

        btn.innerHTML        = `<svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:none;stroke:white;stroke-width:2.5"><polyline points="20 6 9 17 4 12"/></svg> Pesanan Tersimpan!`;
        btn.style.background = '#2d7a45';

        // Redirect ke profile → tab pesanan
        setTimeout(() => {
            window.location.href = '{{ route("profile") }}?tab=pesanan';
        }, 2500);

    } catch (err) {
        showAlert('Terjadi kesalahan jaringan. Periksa koneksi internet kamu.');
        btn.disabled  = false;
        btn.innerHTML = waButtonHTML;
    }
}

function showAlert(msg) {
    const el = document.getElementById('alertBox');
    el.textContent = msg;
    el.style.display = 'block';
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => el.style.display = 'none', 4000);
}
</script>
</body>
</html>