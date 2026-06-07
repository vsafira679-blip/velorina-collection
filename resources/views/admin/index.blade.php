@extends('layouts.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di Admin Panel Velorina!')
@section('content')

{{-- STATS --}}
<div class="stats-grid" style="grid-template-columns:repeat(5,1fr);margin-bottom:24px;">
  <div class="stat-card">
    <div class="stat-label">Total Produk</div>
    <div class="stat-value">{{ $totalProduk }}</div>
    <div class="stat-note">Produk aktif</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Pesanan</div>
    <div class="stat-value">{{ $totalPesanan }}</div>
    <div class="stat-note">Semua waktu</div>
  </div>
  <div class="stat-card" style="border-left:3px solid #C6A15B;">
    <div class="stat-label">Menunggu</div>
    <div class="stat-value" style="color:#C6A15B;">{{ $pesananPending }}</div>
    <div class="stat-note">Perlu konfirmasi</div>
  </div>
  <div class="stat-card" style="border-left:3px solid #7C3AED;">
    <div class="stat-label">Dikirim</div>
    <div class="stat-value" style="color:#7C3AED;">{{ $pesananShipped }}</div>
    <div class="stat-note">Dalam pengiriman</div>
  </div>
  <div class="stat-card" style="border-left:3px solid #2d7a45;">
    <div class="stat-label">Selesai</div>
    <div class="stat-value" style="color:#2d7a45;">{{ $pesananSelesai }}</div>
    <div class="stat-note">Pesanan selesai</div>
  </div>
</div>

{{-- PESANAN TERBARU --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-header">
    <span>Pesanan Masuk Terbaru</span>
    <a href="{{ route('admin.pesanan') }}" class="btn-secondary" style="font-size:9px;padding:5px 14px;">Lihat Semua</a>
  </div>
  <div class="card-body" style="padding:0;">
    @if($recentOrders->isEmpty())
      <div style="padding:40px;text-align:center;color:var(--text-sub);font-size:13px;">Belum ada pesanan masuk.</div>
    @else
    <div style="overflow-x:auto;">
    <table>
      <thead>
        <tr>
          <th>No. Pesanan</th>
          <th>Pemesan</th>
          <th>Detail Produk</th>
          <th>Subtotal</th>
          <th>Ongkir</th>
          <th>Total</th>
          <th>Ekspedisi / Resi</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($recentOrders as $p)
        <tr>
          <td>
            <div style="font-family:monospace;font-size:11px;font-weight:700;color:var(--gold);">
              {{ $p->nomor_pesanan ?? '#'.$p->id }}
            </div>
            <div style="font-size:10px;color:var(--text-sub);">ID: {{ $p->id }}</div>
          </td>
          <td>
            <div style="font-weight:500;font-size:13px;">{{ $p->nama_penerima ?? $p->user?->name ?? '-' }}</div>
            <div style="font-size:10px;color:var(--text-sub);">{{ $p->no_hp ?? '-' }}</div>
          </td>
          <td style="max-width:180px;">
            @forelse($p->details->take(2) as $d)
              <div style="font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ $d->nama_produk ?? '-' }}
                <span style="color:var(--text-sub);">x{{ $d->jumlah ?? 1 }}</span>
              </div>
            @empty
              <span style="font-size:11px;color:var(--text-sub);">-</span>
            @endforelse
            @if($p->details->count() > 2)
              <div style="font-size:10px;color:var(--gold);">+{{ $p->details->count() - 2 }} lagi</div>
            @endif
          </td>
          <td style="font-size:12px;">{{ $p->subtotal_formatted }}</td>
          <td style="font-size:12px;">Rp {{ number_format($p->ongkir ?? 0, 0, ',', '.') }}</td>
          <td style="font-weight:600;font-size:13px;">{{ $p->total_formatted }}</td>
          <td>
            <div style="font-size:11px;font-weight:500;">{{ $p->ekspedisi ?? '-' }}</div>
            @if(!empty($p->no_resi))
              <div style="font-family:monospace;font-size:10px;color:var(--gold);">{{ $p->no_resi }}</div>
            @else
              <div style="font-size:10px;color:var(--text-sub);">Belum ada resi</div>
            @endif
          </td>
          <td>
            <span style="background:{{ $p->status_bg }};color:{{ $p->status_color }};padding:3px 10px;border-radius:100px;font-size:9.5px;font-weight:500;white-space:nowrap;border:1px solid {{ $p->status_color }}33;">
              {{ $p->status_label }}
            </span>
          </td>
          <td style="font-size:11px;color:var(--text-sub);white-space:nowrap;">
            {{ $p->created_at->format('d M Y') }}<br>{{ $p->created_at->format('H:i') }}
          </td>
          <td>
            <a href="{{ route('admin.pesanan.show', $p->id) }}" class="btn-edit">Detail</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    </div>
    @endif
  </div>
</div>

{{-- MENU CEPAT & INFO --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
  <div class="card">
    <div class="card-header"><span>Menu Cepat</span></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
      <a href="{{ route('admin.produk.tambah') }}" class="btn-primary">+ Tambah Produk Baru</a>
      <a href="{{ route('admin.produk') }}" class="btn-secondary">Kelola Semua Produk</a>
      <a href="{{ route('admin.pesanan') }}" class="btn-secondary">Kelola Pesanan</a>
      <a href="{{ route('admin.testimoni') }}" class="btn-secondary">Lihat Testimoni</a>
      <a href="{{ url('/') }}" target="_blank" class="btn-secondary">Lihat Website</a>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><span>Info Admin</span></div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:12px;font-size:12.5px;color:var(--text-sub);">
        <div><span style="color:var(--text);font-weight:500;">{{ Auth::user()->name }}</span></div>
        <div>{{ Auth::user()->email }}</div>
        <div>Login: {{ now()->format('d M Y, H:i') }}</div>
        <div>
          <a href="{{ url('/') }}" target="_blank" style="color:var(--gold);text-decoration:none;">
            {{ url('/') }}
          </a>
        </div>
        <div style="margin-top:4px;">
          <span style="font-size:11px;background:#f0fdf4;color:#2d7a45;border:1px solid #b8e0c2;padding:3px 10px;border-radius:100px;">
            Website Online
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
