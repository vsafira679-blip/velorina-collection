@extends('layouts.admin')

@section('title', 'Media & Tampilan')
@section('subtitle', 'Upload dan kelola foto tampilan website')

@section('content')

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
  @csrf

  {{-- INFO TOKO --}}
  <div class="card">
    <div class="card-header"><span>Informasi Toko</span></div>
    <div class="card-body">
      <div class="form-grid">
        <div class="field">
          <label>Nama Toko</label>
          <input type="text" name="shop_name" value="{{ $settings['shop_name'] ?? 'Velorina Collection' }}">
        </div>
        <div class="field">
          <label>No WhatsApp (format: 628xxx)</label>
          <input type="text" name="shop_whatsapp" value="{{ $settings['shop_whatsapp'] ?? '6281221289047' }}">
        </div>
        <div class="field form-full">
          <label>Alamat</label>
          <input type="text" name="shop_address" value="{{ $settings['shop_address'] ?? '' }}">
        </div>
      </div>
    </div>
  </div>

  {{-- FOTO HERO --}}
  <div class="card">
    <div class="card-header"><span>🖼 Foto Hero</span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">
        <div>
          <div style="font-size:10px;color:var(--text-sub);margin-bottom:8px;font-weight:500;text-transform:uppercase;letter-spacing:1px;">Foto saat ini</div>
          @if(!empty($settings['hero_image']))
            <img src="{{ $settings['hero_image'] }}" style="width:100%;height:200px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
          @else
            <div style="width:100%;height:200px;background:var(--bg2);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-sub);font-size:12px;">Belum ada foto</div>
          @endif
        </div>
        <div class="field">
          <label>Upload Foto Hero Baru</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:24px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('heroInput').click()">
            <img id="heroPreview" src="" style="max-height:100px;display:none;margin:0 auto 10px;border-radius:6px;">
            <div id="heroPlaceholder">
              <div style="font-size:28px;margin-bottom:8px;">📸</div>
              <div style="font-size:12px;color:var(--text-sub);">Klik untuk upload</div>
              <div style="font-size:10px;color:var(--text-sub);margin-top:4px;">Rekomendasi: 800×900px</div>
            </div>
            <input type="file" id="heroInput" name="hero_image" accept="image/*" style="display:none;" onchange="previewImg(this,'heroPreview','heroPlaceholder')">
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- VOUCHER POPUP --}}
  <div class="card">
    <div class="card-header"><span>🎟 Voucher Popup (Welcome Popup)</span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">
        <div>
          <div style="font-size:10px;color:var(--text-sub);margin-bottom:8px;font-weight:500;text-transform:uppercase;letter-spacing:1px;">Gambar popup saat ini</div>
          @if(!empty($settings['voucher_image']))
            <img src="{{ $settings['voucher_image'] }}" style="width:100%;height:200px;object-fit:contain;border-radius:10px;border:1px solid var(--border);background:#f5f0e8;">
          @else
            <div style="width:100%;height:200px;background:var(--bg2);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-sub);font-size:12px;">Belum ada gambar popup</div>
          @endif
        </div>
        <div class="field">
          <label>Upload Gambar Voucher Popup</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:24px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('voucherInput').click()">
            <img id="voucherPreview" src="" style="max-height:100px;display:none;margin:0 auto 10px;border-radius:6px;">
            <div id="voucherPlaceholder">
              <div style="font-size:28px;margin-bottom:8px;">🎟</div>
              <div style="font-size:12px;color:var(--text-sub);">Klik untuk upload</div>
              <div style="font-size:10px;color:var(--text-sub);margin-top:4px;">Rekomendasi: 1:1 (square), maks 2MB</div>
            </div>
            <input type="file" id="voucherInput" name="voucher_image" accept="image/*" style="display:none;" onchange="previewImg(this,'voucherPreview','voucherPlaceholder')">
          </div>
          <div style="margin-top:10px;padding:10px 14px;background:#fff8e6;border:1px solid #f0d070;border-radius:8px;font-size:11px;color:#7a5c00;">
            💡 Popup ini muncul otomatis saat pengunjung pertama kali membuka website. Cocok untuk promo, diskon, atau voucher spesial.
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- PROMO BANNER 1 --}}
  <div class="card">
    <div class="card-header"><span>🎁 Promo Banner 1 (Slide Pertama)</span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;margin-bottom:20px;">
        <div>
          <div style="font-size:10px;color:var(--text-sub);margin-bottom:8px;font-weight:500;text-transform:uppercase;letter-spacing:1px;">Foto promo 1 saat ini</div>
          @if(!empty($settings['promo_image']))
            <img src="{{ $settings['promo_image'] }}" style="width:100%;height:160px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
          @else
            <div style="width:100%;height:160px;background:var(--bg2);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-sub);font-size:12px;">Belum ada foto</div>
          @endif
        </div>
        <div class="field">
          <label>Upload Foto Promo 1</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('promo1Input').click()">
            <img id="promo1Preview" src="" style="max-height:80px;display:none;margin:0 auto 8px;border-radius:6px;">
            <div id="promo1Placeholder"><div style="font-size:24px;margin-bottom:6px;">📸</div><div style="font-size:12px;color:var(--text-sub);">Klik untuk upload</div></div>
            <input type="file" id="promo1Input" name="promo_image" accept="image/*" style="display:none;" onchange="previewImg(this,'promo1Preview','promo1Placeholder')">
          </div>
        </div>
      </div>
      <div class="form-grid">
        <div class="field form-full">
          <label>Judul Promo 1</label>
          <input type="text" name="promo_title" value="{{ $settings['promo_title'] ?? 'Diskon 20% Untuk Pengguna Baru' }}">
        </div>
        <div class="field form-full">
          <label>Deskripsi Promo 1</label>
          <textarea name="promo_desc">{{ $settings['promo_desc'] ?? 'Daftar sekarang dan dapatkan diskon langsung untuk pembelian pertamamu!' }}</textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- PROMO BANNER 2 --}}
  <div class="card">
    <div class="card-header"><span>✨ Promo Banner 2 (Slide Kedua)</span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;margin-bottom:20px;">
        <div>
          <div style="font-size:10px;color:var(--text-sub);margin-bottom:8px;font-weight:500;text-transform:uppercase;letter-spacing:1px;">Foto promo 2 saat ini</div>
          @if(!empty($settings['promo2_image']))
            <img src="{{ $settings['promo2_image'] }}" style="width:100%;height:160px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
          @else
            <div style="width:100%;height:160px;background:var(--bg2);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-sub);font-size:12px;">Belum ada foto</div>
          @endif
        </div>
        <div class="field">
          <label>Upload Foto Promo 2</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('promo2Input').click()">
            <img id="promo2Preview" src="" style="max-height:80px;display:none;margin:0 auto 8px;border-radius:6px;">
            <div id="promo2Placeholder"><div style="font-size:24px;margin-bottom:6px;">📸</div><div style="font-size:12px;color:var(--text-sub);">Klik untuk upload</div></div>
            <input type="file" id="promo2Input" name="promo2_image" accept="image/*" style="display:none;" onchange="previewImg(this,'promo2Preview','promo2Placeholder')">
          </div>
        </div>
      </div>
      <div class="form-grid">
        <div class="field form-full">
          <label>Judul Promo 2</label>
          <input type="text" name="promo2_title" value="{{ $settings['promo2_title'] ?? 'Premium Mukena Series' }}">
        </div>
        <div class="field form-full">
          <label>Deskripsi Promo 2</label>
          <textarea name="promo2_desc">{{ $settings['promo2_desc'] ?? "Koleksi pilihan dengan harga terbaik.\nNyaman digunakan untuk beribadah setiap hari." }}</textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- PROMO BANNER 3 --}}
  <div class="card">
    <div class="card-header"><span>🌟 Promo Banner 3 (Slide Ketiga)</span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;margin-bottom:20px;">
        <div>
          <div style="font-size:10px;color:var(--text-sub);margin-bottom:8px;font-weight:500;text-transform:uppercase;letter-spacing:1px;">Foto promo 3 saat ini</div>
          @if(!empty($settings['promo3_image']))
            <img src="{{ $settings['promo3_image'] }}" style="width:100%;height:160px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
          @else
            <div style="width:100%;height:160px;background:var(--bg2);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-sub);font-size:12px;">Belum ada foto</div>
          @endif
        </div>
        <div class="field">
          <label>Upload Foto Promo 3</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('promo3Input').click()">
            <img id="promo3Preview" src="" style="max-height:80px;display:none;margin:0 auto 8px;border-radius:6px;">
            <div id="promo3Placeholder"><div style="font-size:24px;margin-bottom:6px;">📸</div><div style="font-size:12px;color:var(--text-sub);">Klik untuk upload</div></div>
            <input type="file" id="promo3Input" name="promo3_image" accept="image/*" style="display:none;" onchange="previewImg(this,'promo3Preview','promo3Placeholder')">
          </div>
        </div>
      </div>
      <div class="form-grid">
        <div class="field form-full">
          <label>Judul Promo 3</label>
          <input type="text" name="promo3_title" value="{{ $settings['promo3_title'] ?? 'Koleksi Hijab Terbaru' }}">
        </div>
        <div class="field form-full">
          <label>Deskripsi Promo 3</label>
          <textarea name="promo3_desc">{{ $settings['promo3_desc'] ?? "Tampil stylish dengan koleksi hijab terbaru kami.\nDesain modern, bahan premium, harga terjangkau." }}</textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- FOTO ABOUT --}}
  <div class="card">
    <div class="card-header"><span>🏪 Foto Tentang Kami</span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">
        <div>
          <div style="font-size:10px;color:var(--text-sub);margin-bottom:8px;font-weight:500;text-transform:uppercase;letter-spacing:1px;">Foto about saat ini</div>
          @if(!empty($settings['about_image']))
            <img src="{{ $settings['about_image'] }}" style="width:100%;height:200px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
          @else
            <div style="width:100%;height:200px;background:var(--bg2);border-radius:10px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-sub);font-size:12px;">Belum ada foto — silakan upload</div>
          @endif
        </div>
        <div class="field">
          <label>Upload Foto About Baru</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:24px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('aboutInput').click()">
            <img id="aboutPreview" src="" style="max-height:100px;display:none;margin:0 auto 10px;border-radius:6px;">
            <div id="aboutPlaceholder">
              <div style="font-size:28px;margin-bottom:8px;">📸</div>
              <div style="font-size:12px;color:var(--text-sub);">Klik untuk upload</div>
              <div style="font-size:10px;color:var(--text-sub);margin-top:4px;">Rekomendasi: 800×1000px</div>
            </div>
            <input type="file" id="aboutInput" name="about_image" accept="image/*" style="display:none;" onchange="previewImg(this,'aboutPreview','aboutPlaceholder')">
          </div>
          <div id="aboutFileInfo" style="margin-top:8px;font-size:11px;color:green;display:none;"></div>
        </div>
      </div>
    </div>
  </div>

  <div style="padding:4px 0 20px;">
    <button type="submit" class="btn-save" style="font-size:11px;padding:13px 36px;">💾 Simpan Semua Perubahan</button>
  </div>
</form>

<script>
function previewImg(input, previewId, placeholderId) {
  const file = input.files[0];
  if (!file) return;
  const infoEl = document.getElementById('aboutFileInfo');
  if (infoEl && input.id === 'aboutInput') {
    infoEl.textContent = '✓ File dipilih: ' + file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
    infoEl.style.display = 'block';
  }
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById(previewId).src = e.target.result;
    document.getElementById(previewId).style.display = 'block';
    document.getElementById(placeholderId).style.display = 'none';
  };
  reader.readAsDataURL(file);
}
</script>
@endsection