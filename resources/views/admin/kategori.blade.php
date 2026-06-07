@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('subtitle', 'Tambah dan kelola kategori produk')

@section('content')

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

  {{-- Form Tambah / Edit --}}
  <div class="card">
    <div class="card-header">
      <span>{{ isset($edit) ? 'Edit Kategori' : 'Tambah Kategori' }}</span>
      @if(isset($edit))
        <a href="{{ route('admin.kategori') }}" class="btn-secondary">Batal</a>
      @endif
    </div>
    <div class="card-body">
      <form method="POST"
            action="{{ isset($edit) ? route('admin.kategori.update', $edit->id) : route('admin.kategori.simpan') }}"
            enctype="multipart/form-data">
        @csrf
        @if(isset($edit)) @method('PUT') @endif

        {{-- Preview foto saat edit --}}
        @if(isset($edit) && $edit->foto)
        <div style="margin-bottom:16px;">
          <img src="{{ $edit->foto }}" alt="{{ $edit->nama }}"
               style="width:100%;max-height:160px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
          <div style="font-size:11px;color:var(--text-sub);margin-top:4px;">Foto saat ini — upload baru untuk mengganti</div>
        </div>
        @endif

        {{-- Upload Foto --}}
        <div style="margin-bottom:16px;">
          <label style="font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-sub);display:block;margin-bottom:6px;">
            Foto Kategori
          </label>
          <div style="border:2px dashed var(--border);border-radius:10px;padding:16px;text-align:center;background:var(--bg);cursor:pointer;"
               onclick="document.getElementById('fotoInput').click()">
            <img id="fotoPreview" src="" alt=""
                 style="max-height:120px;max-width:100%;border-radius:8px;display:none;margin:0 auto 8px;">
            <div id="fotoPlaceholder">
              <div style="font-size:12px;color:var(--text-sub);">Klik untuk upload foto kategori</div>
              <div style="font-size:10px;color:var(--text-sub);margin-top:2px;">JPG, PNG, WebP — Maks 2MB</div>
            </div>
            <input type="file" id="fotoInput" name="foto" accept="image/*" style="display:none;"
                   onchange="previewFoto(this)">
          </div>
        </div>

        {{-- Nama --}}
        <div style="margin-bottom:16px;">
          <label style="font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-sub);display:block;margin-bottom:6px;">Nama Kategori *</label>
          <input type="text" name="nama"
                 value="{{ old('nama', $edit->nama ?? '') }}"
                 placeholder="cth: Hijab, Gamis, Mukena"
                 required
                 style="width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:inherit;font-size:13px;background:var(--input-bg);color:var(--text);outline:none;">
          @error('nama')
            <div style="color:#c0392b;font-size:11px;margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        {{-- Deskripsi --}}
        <div style="margin-bottom:20px;">
          <label style="font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-sub);display:block;margin-bottom:6px;">Deskripsi (opsional)</label>
          <textarea name="deskripsi"
                    placeholder="Deskripsi singkat kategori..."
                    rows="3"
                    style="width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:inherit;font-size:13px;background:var(--input-bg);color:var(--text);resize:vertical;outline:none;">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn-save">
          {{ isset($edit) ? 'Update Kategori' : 'Simpan Kategori' }}
        </button>
      </form>
    </div>
  </div>

  {{-- Daftar Kategori --}}
  <div class="card">
    <div class="card-header">
      <span>Daftar Kategori</span>
      <span style="font-size:12px;color:var(--text-sub);">{{ $kategoris->count() }} kategori</span>
    </div>
    <div class="card-body" style="padding:0;">
      @if($kategoris->isEmpty())
        <div style="padding:40px;text-align:center;color:var(--text-sub);font-size:13px;">
          Belum ada kategori. Tambahkan yang pertama!
        </div>
      @else
        @foreach($kategoris as $kat)
        <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;border-bottom:1px solid var(--border);">
          {{-- Foto --}}
          <div style="width:52px;height:52px;border-radius:8px;overflow:hidden;flex-shrink:0;background:var(--bg2);border:1px solid var(--border);">
            @if($kat->foto)
              <img src="{{ $kat->foto }}" alt="{{ $kat->nama }}"
                   style="width:100%;height:100%;object-fit:cover;">
            @else
              <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:20px;">🏷️</div>
            @endif
          </div>
          {{-- Info --}}
          <div style="flex:1;min-width:0;">
            <div style="font-size:13px;font-weight:500;color:var(--text);">{{ $kat->nama }}</div>
            <div style="font-size:11px;color:var(--text-sub);font-family:monospace;">{{ $kat->slug }}</div>
            <div style="font-size:11px;color:var(--text-sub);margin-top:2px;">{{ $kat->jumlah_produk }} produk</div>
          </div>
          {{-- Aksi --}}
          <div style="display:flex;gap:6px;flex-shrink:0;">
            <a href="{{ route('admin.kategori.edit', $kat->id) }}" class="btn-edit">Edit</a>
            <form method="POST" action="{{ route('admin.kategori.hapus', $kat->id) }}"
                  onsubmit="return confirm('Hapus kategori {{ $kat->nama }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn-danger">Hapus</button>
            </form>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>

</div>

<script>
function previewFoto(input) {
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('fotoPreview').src = e.target.result;
    document.getElementById('fotoPreview').style.display = 'block';
    document.getElementById('fotoPlaceholder').style.display = 'none';
  };
  reader.readAsDataURL(file);
}
</script>
@endsection