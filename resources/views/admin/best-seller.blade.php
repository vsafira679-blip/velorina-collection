@extends('layouts.admin')

@section('title', 'Kelola Best Seller')
@section('subtitle', 'Atur produk yang tampil di section Best Seller')

@section('content')

<div class="card">
  <div class="card-header">
    <span>Produk Best Seller</span>
    <span style="font-size:12px;color:var(--text-sub);">
      {{ $bestSeller->count() }} produk ditandai best seller
    </span>
  </div>
  <div class="card-body" style="padding:0;">
    @if($semuaProduk->isEmpty())
      <div style="padding:40px;text-align:center;color:var(--text-sub);">Belum ada produk.</div>
    @else
      <table>
        <thead>
          <tr>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th style="text-align:center;">Best Seller</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($semuaProduk as $p)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ $p->gambar ?? 'https://via.placeholder.com/40x52' }}"
                     class="prod-img"
                     onerror="this.src='https://via.placeholder.com/40x52'">
                <div>
                  <div style="font-weight:500;font-size:13px;">{{ $p->nama }}</div>
                  <div style="font-size:10px;color:var(--text-sub);">{{ $p->slug }}</div>
                </div>
              </div>
            </td>
            <td>
              <span style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--text-sub);">
                {{ $p->kategori }}
              </span>
            </td>
            <td style="font-size:13px;">
              Rp {{ number_format($p->harga, 0, ',', '.') }}
            </td>
            <td style="text-align:center;">
              @if($p->is_best_seller)
                <span class="badge badge-bestseller">★ Best Seller</span>
              @else
                <span style="font-size:11px;color:var(--text-sub);">—</span>
              @endif
            </td>
            <td style="text-align:right;">
              <form method="POST" action="{{ route('admin.best-seller.toggle', $p->id) }}">
                @csrf
                @method('PUT')
                @if($p->is_best_seller)
                  <button type="submit" class="btn-danger"
                          onclick="return confirm('Hapus dari Best Seller?')">
                    Hapus dari Best Seller
                  </button>
                @else
                  <button type="submit" class="btn-edit"
                          style="border-color:var(--gold);color:var(--gold);">
                    + Jadikan Best Seller
                  </button>
                @endif
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</div>

{{-- Info --}}
<div class="card">
  <div class="card-header">
    <span>Produk yang Tampil di Best Seller</span>
    <a href="{{ route('admin.produk') }}" class="btn-secondary">Kelola Produk</a>
  </div>
  <div class="card-body">
    @if($bestSeller->isEmpty())
      <div style="text-align:center;padding:20px;color:var(--text-sub);font-size:13px;">
        Belum ada produk best seller. Tandai produk di atas!
      </div>
    @else
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;">
        @foreach($bestSeller as $p)
        <div style="border:1px solid var(--border);border-radius:10px;overflow:hidden;background:var(--bg);">
          <img src="{{ $p->gambar ?? 'https://via.placeholder.com/160x120' }}"
               style="width:100%;height:120px;object-fit:cover;"
               onerror="this.src='https://via.placeholder.com/160x120'">
          <div style="padding:10px;">
            <div style="font-size:12px;font-weight:500;color:var(--text);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              {{ $p->nama }}
            </div>
            <div style="font-size:11px;color:var(--gold);">★ Best Seller</div>
          </div>
        </div>
        @endforeach
      </div>
    @endif
  </div>
</div>

@endsection