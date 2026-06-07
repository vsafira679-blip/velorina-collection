@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('subtitle', 'Tambah, edit, dan hapus produk katalog')

@section('content')
<div class="card">
  <div class="card-header">
    <span>Daftar Produk ({{ $products->count() }})</span>
    <a href="{{ route('admin.produk.tambah') }}" class="btn-primary">+ Tambah Produk</a>
  </div>
  <div style="overflow-x:auto;">
    <table>
      <thead>
        <tr>
          <th>Foto</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $p)
        @php
          // Normalkan path gambar — bisa /storage/..., storage/..., atau URL penuh
          $imgSrc = null;
          if (!empty($p->gambar)) {
            if (str_starts_with($p->gambar, 'http')) {
              $imgSrc = $p->gambar;
            } elseif (str_starts_with($p->gambar, '/storage/')) {
              $imgSrc = asset(ltrim($p->gambar, '/'));
            } elseif (str_starts_with($p->gambar, 'storage/')) {
              $imgSrc = asset($p->gambar);
            } else {
              $imgSrc = asset('storage/' . ltrim($p->gambar, '/'));
            }
          }
        @endphp
        <tr>
          <td>
            <img
              src="{{ $imgSrc ?? '' }}"
              alt="{{ $p->nama }}"
              class="prod-img"
              style="width:64px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--border);background:var(--bg2);"
              onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            >
            <div style="display:none;width:64px;height:80px;border-radius:8px;border:1px solid var(--border);background:var(--bg2);align-items:center;justify-content:center;font-size:20px;">👗</div>
          </td>
          <td>
            <div style="font-weight:500;font-size:13px;">{{ $p->nama }}</div>
            @if($p->harga_coret)
              <div style="font-size:10px;color:#9c8f82;text-decoration:line-through;">
                Rp {{ number_format($p->harga_coret, 0, ',', '.') }}
              </div>
            @endif
          </td>
          <td style="text-transform:capitalize;">{{ str_replace('-', ' ', $p->kategori) }}</td>
          <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
          <td>
            <span style="font-size:12px;{{ ($p->stok ?? 0) <= 5 ? 'color:#c0392b;font-weight:500;' : '' }}">
              {{ $p->stok ?? 0 }}
            </span>
            @if(($p->stok ?? 0) <= 5)
              <div style="font-size:9px;color:#c0392b;">Stok menipis</div>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn-edit">Edit</a>
            <form
              method="POST"
              action="{{ route('admin.produk.hapus', $p->id) }}"
              style="display:inline;"
              onsubmit="return confirm('Hapus produk \'{{ addslashes($p->nama) }}\'?')"
            >
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;padding:40px;color:#9c8f82;">
            Belum ada produk.
            <a href="{{ route('admin.produk.tambah') }}" style="color:#c8a97a;">Tambah sekarang →</a>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection