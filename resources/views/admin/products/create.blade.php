@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('subtitle', 'Tambah produk baru ke katalog')

@section('content')
<div class="card">
  <div class="card-header">
    <span>Tambah Produk Baru</span>
    <a href="{{ route('admin.produk') }}" class="btn-secondary">← Kembali</a>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.produk.simpan') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-grid">

        <div class="field">
          <label>Nama Produk *</label>
          <input type="text" name="nama" value="{{ old('nama') }}" placeholder="cth: Gamis Syari Premium" required>
        </div>

        <div class="field">
          <label>Kategori *</label>
          <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $kat)
              <option value="{{ $kat->slug }}" {{ old('kategori') == $kat->slug ? 'selected' : '' }}>{{ $kat->nama }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label>Harga Default (Rp) *</label>
          <input type="number" name="harga" id="hargaDefault" value="{{ old('harga') }}" placeholder="189000" min="0" required oninput="updateHargaPlaceholder()">
          <div style="font-size:11px;color:var(--text-sub);margin-top:4px;">Harga ini dipakai untuk ukuran yang tidak diisi harga khususnya</div>
        </div>

        <div class="field">
          <label>Harga Coret (Rp)</label>
          <input type="number" name="harga_coret" value="{{ old('harga_coret') }}" placeholder="250000" min="0">
        </div>

        <div class="field">
          <label>Stok</label>
          <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0">
        </div>

        <div class="field">
          <label>Status</label>
          <select name="is_active">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
          </select>
        </div>

        <div class="field">
          <label>Best Seller</label>
          <select name="is_best_seller">
            <option value="0" {{ old('is_best_seller','0')=='0'?'selected':'' }}>Tidak</option>
            <option value="1" {{ old('is_best_seller')=='1'?'selected':'' }}>Ya — Tampilkan di Best Seller</option>
          </select>
        </div>

        {{-- UKURAN --}}
        <div class="field form-full">
          <label>Ukuran Tersedia</label>
          <div style="font-size:11px;color:var(--text-sub);margin-bottom:10px;">Centang ukuran yang tersedia</div>
          <div style="display:flex;flex-wrap:wrap;gap:10px;">
            @php $ukuranOptions=['S','M','L','XL','XXL','All Size','Jumbo','Anak Kecil']; $oldUkuran=old('ukuran',[]); @endphp
            @foreach($ukuranOptions as $uk)
            @php $checked=in_array($uk,$oldUkuran); @endphp
            <label style="display:flex;align-items:center;gap:8px;background:var(--bg);border:1.5px solid {{ $checked?'var(--gold)':'var(--border)' }};border-radius:8px;padding:8px 14px;cursor:pointer;transition:all .2s;font-size:12px;font-weight:400;letter-spacing:0;text-transform:none;{{ $checked?'background:rgba(200,169,122,.1);':'' }}" class="ukuran-label">
              <input type="checkbox" name="ukuran[]" value="{{ $uk }}" {{ $checked?'checked':'' }} onchange="toggleUkuranStyle(this);renderHargaUkuran()" style="accent-color:var(--gold);width:15px;height:15px;">
              {{ $uk }}
            </label>
            @endforeach
          </div>
          <div style="margin-top:10px;">
            <label style="font-size:11px;color:var(--text-sub);display:block;margin-bottom:4px;">Ukuran custom (pisahkan koma)</label>
            <input type="text" name="ukuran_custom" value="{{ old('ukuran_custom') }}" placeholder="cth: 3XL, 4XL, 38, 40" oninput="renderHargaUkuran()" style="width:100%;padding:9px 12px;border:1.5px solid var(--input-border);border-radius:8px;font-size:13px;background:var(--input-bg);color:var(--text);">
          </div>
        </div>

        {{-- HARGA PER UKURAN --}}
        <div class="field form-full" id="hargaUkuranWrap" style="display:none;">
          <label>💰 Harga Per Ukuran</label>
          <div style="font-size:11px;color:var(--text-sub);margin-bottom:12px;">Kosongkan jika harga sama dengan harga default di atas</div>
          <div id="hargaUkuranList" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;"></div>
        </div>

        {{-- Gambar Utama --}}
        <div class="field form-full">
          <label>Gambar Utama</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;background:var(--bg);cursor:pointer;" onclick="document.getElementById('imageInput').click()">
            <img id="imagePreview" src="" style="max-height:200px;max-width:100%;border-radius:8px;display:none;margin:0 auto 12px;">
            <div id="imagePlaceholder">
              <div style="font-size:13px;color:var(--text-sub);">Klik untuk upload gambar utama</div>
              <div style="font-size:11px;color:var(--text-sub);margin-top:4px;">JPG, PNG, WebP — Maks 2MB</div>
            </div>
            <input type="file" id="imageInput" name="gambar" accept="image/*" style="display:none;" onchange="previewUtama(this)">
          </div>
        </div>

        {{-- Galeri --}}
        <div class="field form-full">
          <label>Gambar Tambahan (opsional)</label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;background:var(--bg);cursor:pointer;margin-bottom:12px;" onclick="document.getElementById('galeriInput').click()">
            <div style="font-size:13px;color:var(--text-sub);">Klik untuk pilih gambar tambahan</div>
            <div style="font-size:11px;color:var(--text-sub);margin-top:4px;">Bisa pilih beberapa sekaligus</div>
            <input type="file" id="galeriInput" accept="image/*" multiple style="display:none;" onchange="tambahGaleri(this)">
          </div>
          <div id="galeriList" style="display:flex;flex-direction:column;gap:12px;"></div>
        </div>

        <div class="field form-full">
          <label>Deskripsi Produk</label>
          <textarea name="deskripsi" placeholder="Deskripsi produk...">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-save">Simpan Produk</button>
          <a href="{{ route('admin.produk') }}" class="btn-secondary">Batal</a>
        </div>
      </div>
    </form>
  </div>
</div>

<style>
.galeri-item{display:flex;align-items:center;gap:12px;padding:12px;border:1px solid var(--border);border-radius:10px;background:var(--bg);}
.galeri-item img{width:70px;height:90px;object-fit:cover;border-radius:6px;border:1px solid var(--border);flex-shrink:0;}
.galeri-item input[type="text"]{flex:1;padding:8px 12px;border:1.5px solid var(--input-border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:12px;color:var(--text);background:var(--input-bg);}
.galeri-item input[type="text"]:focus{border-color:var(--gold);outline:none;}
.galeri-hapus{padding:6px 12px;background:transparent;color:#c0392b;border:1.5px solid #f5c6c2;border-radius:100px;font-size:10px;cursor:pointer;white-space:nowrap;}
.galeri-hapus:hover{background:#fdf0ef;}
.harga-ukuran-item{background:var(--bg);border:1.5px solid var(--border);border-radius:10px;padding:14px;}
.harga-ukuran-item label{font-size:11px;font-weight:600;color:var(--text-sub);letter-spacing:1px;text-transform:uppercase;display:block;margin-bottom:6px;}
.harga-ukuran-item input{width:100%;padding:8px 12px;border:1.5px solid var(--input-border);border-radius:8px;font-size:13px;background:var(--input-bg);color:var(--text);}
.harga-ukuran-item input:focus{border-color:var(--gold);outline:none;}
</style>

<script>
let galeriIndex = 0;

function toggleUkuranStyle(cb) {
  const label = cb.closest('label');
  if (cb.checked) { label.style.borderColor='var(--gold)'; label.style.background='rgba(200,169,122,.1)'; }
  else            { label.style.borderColor='var(--border)'; label.style.background='var(--bg)'; }
}

function getUkuranAktif() {
  const checked = [...document.querySelectorAll('input[name="ukuran[]"]:checked')].map(c => c.value);
  const custom  = document.querySelector('input[name="ukuran_custom"]').value;
  const customs = custom ? custom.split(',').map(s => s.trim()).filter(Boolean) : [];
  return [...checked, ...customs];
}

function renderHargaUkuran() {
  const ukuranList = getUkuranAktif();
  const wrap = document.getElementById('hargaUkuranWrap');
  const list = document.getElementById('hargaUkuranList');

  if (ukuranList.length === 0) { wrap.style.display = 'none'; return; }
  wrap.style.display = 'block';

  // Simpan nilai yang sudah diisi
  const existing = {};
  list.querySelectorAll('input[type="number"]').forEach(inp => {
    existing[inp.dataset.ukuran] = inp.value;
  });

  list.innerHTML = '';
  const defaultHarga = document.getElementById('hargaDefault').value || '';

  ukuranList.forEach(uk => {
    const div = document.createElement('div');
    div.className = 'harga-ukuran-item';
    div.innerHTML = `
      <label>Ukuran ${uk}</label>
      <input type="number" name="harga_per_ukuran[${uk}]"
             data-ukuran="${uk}"
             value="${existing[uk] || ''}"
             placeholder="${defaultHarga ? 'Default: Rp '+Number(defaultHarga).toLocaleString('id') : 'Sama dengan default'}"
             min="0">
    `;
    list.appendChild(div);
  });
}

function updateHargaPlaceholder() {
  const val = document.getElementById('hargaDefault').value;
  document.querySelectorAll('#hargaUkuranList input[type="number"]').forEach(inp => {
    inp.placeholder = val ? 'Default: Rp ' + Number(val).toLocaleString('id') : 'Sama dengan default';
  });
}

function previewUtama(input) {
  const file = input.files[0]; if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById('imagePreview').src = e.target.result;
    document.getElementById('imagePreview').style.display = 'block';
    document.getElementById('imagePlaceholder').style.display = 'none';
  };
  reader.readAsDataURL(file);
}

function tambahGaleri(input) {
  const files = Array.from(input.files);
  const list  = document.getElementById('galeriList');
  files.forEach(file => {
    const idx = galeriIndex++;
    const reader = new FileReader();
    reader.onload = e => {
      const item = document.createElement('div');
      item.className = 'galeri-item';
      item.id = 'galeri-item-' + idx;
      item.innerHTML = `<img src="${e.target.result}"><input type="text" name="galeri_desc[]" placeholder="Deskripsi, cth: Warna Dusty Pink"><button type="button" class="galeri-hapus" onclick="hapusGaleri(${idx})">Hapus</button>`;
      const fi = document.createElement('input');
      fi.type='file'; fi.name='galeri[]'; fi.style.display='none'; fi.id='galeri-file-'+idx;
      const dt = new DataTransfer(); dt.items.add(file); fi.files = dt.files;
      item.appendChild(fi); list.appendChild(item);
    };
    reader.readAsDataURL(file);
  });
  input.value = '';
}

function hapusGaleri(idx) { document.getElementById('galeri-item-'+idx)?.remove(); }
</script>
@endsection