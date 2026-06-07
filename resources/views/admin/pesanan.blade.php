@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@section('subtitle', 'Pantau dan kelola semua pesanan masuk')
@section('content')

{{-- FILTER STATUS --}}
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
  @php
  $statuses = [
    'all'        => ['label' => 'Semua',      'count' => $counts['all']],
    'pending'    => ['label' => 'Menunggu',   'count' => $counts['pending']],
    'processing' => ['label' => 'Diproses',   'count' => $counts['processing']],
    'completed'  => ['label' => 'Selesai',    'count' => $counts['completed']],
    'cancelled'  => ['label' => 'Dibatalkan', 'count' => $counts['cancelled']],
  ];
  @endphp
  @foreach($statuses as $key => $val)
  <a href="{{ route('admin.pesanan', ['status' => $key]) }}"
     style="padding:6px 16px;border-radius:100px;font-size:9.5px;font-weight:500;letter-spacing:1px;text-decoration:none;border:1px solid var(--border);transition:all .2s;
     {{ $status === $key ? 'background:var(--black);color:var(--bg);border-color:var(--black);' : 'background:var(--card);color:var(--text-sub);' }}">
    {{ $val['label'] }} ({{ $val['count'] }})
  </a>
  @endforeach
</div>

{{-- TABEL --}}
<div class="card">
  <div class="card-header">
    <span>Daftar Pesanan</span>
    <span style="font-size:11px;color:var(--text-sub);">{{ $pesanans->total() }} pesanan</span>
  </div>
  <div class="card-body" style="padding:0;">
    @if($pesanans->isEmpty())
      <div style="padding:48px;text-align:center;color:var(--text-sub);font-size:13px;">Tidak ada pesanan untuk filter ini.</div>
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
        @foreach($pesanans as $p)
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
            <div style="font-size:10px;color:var(--text-sub);">{{ $p->ekspedisi ?? '-' }}</div>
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
          <td style="white-space:nowrap;">
            <a href="{{ route('admin.pesanan.show', $p->id) }}" class="btn-edit">Detail</a>
            <form method="POST" action="{{ route('admin.pesanan.hapus', $p->id) }}" style="display:inline;"
                  onsubmit="return confirm('Hapus pesanan ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    </div>
    <div style="padding:16px 20px;">
      {{ $pesanans->appends(['status' => $status])->links() }}
    </div>
    @endif
  </div>
</div>
@endsection
