@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('subtitle', 'No: ' . ($pesanan->nomor_pesanan ?? '#'.$pesanan->id))
@section('content')

<div style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;align-items:center;">
  <a href="{{ route('admin.pesanan') }}" class="btn-secondary">Kembali</a>
  <span style="font-family:monospace;font-size:14px;font-weight:700;color:var(--gold);background:var(--bg2);padding:6px 16px;border-radius:100px;">
    {{ $pesanan->nomor_pesanan ?? '#'.$pesanan->id }}
  </span>
  <span style="background:{{ $pesanan->status_bg }};color:{{ $pesanan->status_color }};padding:5px 14px;border-radius:100px;font-size:10px;font-weight:600;border:1px solid {{ $pesanan->status_color }}33;">
    {{ $pesanan->status_label }}
  </span>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

  {{-- KIRI --}}
  <div style="display:flex;flex-direction:column;gap:20px;">

    {{-- INFO PEMESAN --}}
    <div class="card">
      <div class="card-header"><span>Informasi Pemesan</span></div>
      <div class="card-body">
        <table style="width:100%;border-collapse:collapse;">
          <tr>
            <td style="font-size:11px;color:var(--text-sub);padding:7px 0;width:38%;vertical-align:top;">Nama Penerima</td>
            <td style="font-size:13px;padding:7px 0;">{{ $pesanan->nama_penerima ?? '-' }}</td>
          </tr>
          <tr>
            <td style="font-size:11px;color:var(--text-sub);padding:7px 0;vertical-align:top;">No. HP</td>
            <td style="font-size:13px;padding:7px 0;">{{ $pesanan->no_hp ?? '-' }}</td>
          </tr>
          <tr>
            <td style="font-size:11px;color:var(--text-sub);padding:7px 0;vertical-align:top;">Alamat</td>
            <td style="font-size:13px;padding:7px 0;">{{ $pesanan->alamat ?? '-' }}</td>
          </tr>
          <tr>
            <td style="font-size:11px;color:var(--text-sub);padding:7px 0;vertical-align:top;">Metode Bayar</td>
            <td style="font-size:13px;padding:7px 0;">{{ $pesanan->ekspedisi ?? '-' }}</td>
          </tr>
          <tr>
            <td style="font-size:11px;color:var(--text-sub);padding:7px 0;vertical-align:top;">Catatan</td>
            <td style="font-size:13px;padding:7px 0;">{{ $pesanan->catatan ?: '-' }}</td>
          </tr>
        </table>
      </div>
    </div>

    {{-- DETAIL PRODUK --}}
    <div class="card">
      <div class="card-header"><span>Detail Produk</span></div>
      <div class="card-body" style="padding:0;">
        <table>
          <thead>
            <tr>
              <th>Produk</th>
              <th>Ukuran</th>
              <th>Warna</th>
              <th style="text-align:center;">Qty</th>
              <th>Harga Satuan</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @forelse($pesanan->details as $d)
            <tr>
              <td>
                <div style="font-weight:500;font-size:13px;">{{ $d->nama_produk ?? '-' }}</div>
              </td>
              <td style="font-size:12px;">{{ $d->ukuran ?? '-' }}</td>
              <td style="font-size:12px;">{{ $d->warna ?? '-' }}</td>
              <td style="text-align:center;">{{ $d->jumlah ?? 1 }}</td>
              <td>Rp {{ number_format($d->harga_satuan ?? 0, 0, ',', '.') }}</td>
              <td style="font-weight:500;">Rp {{ number_format($d->subtotal ?? 0, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="6" style="text-align:center;color:var(--text-sub);padding:20px;">Tidak ada detail produk</td>
            </tr>
            @endforelse
          </tbody>
        </table>

        {{-- RINGKASAN HARGA --}}
        <div style="padding:16px 20px;border-top:1px solid var(--border);">
          <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:7px;">
            <span style="color:var(--text-sub);">Subtotal</span>
            <span>{{ $pesanan->subtotal_formatted }}</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:7px;">
            <span style="color:var(--text-sub);">Ongkos Kirim</span>
            <span>Rp {{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}</span>
          </div>
          @if($pesanan->diskon > 0)
          <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:7px;color:#15803d;">
            <span>Diskon{{ $pesanan->diskon_label ? ' ('.$pesanan->diskon_label.')' : '' }}</span>
            <span>- {{ $pesanan->diskon_formatted }}</span>
          </div>
          @endif
          <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:700;padding-top:10px;border-top:1px solid var(--border);margin-top:4px;">
            <span>Total</span>
            <span style="color:var(--gold);">{{ $pesanan->total_formatted }}</span>
          </div>
        </div>
      </div>
    </div>

  </div>

  {{-- KANAN --}}
  <div style="display:flex;flex-direction:column;gap:20px;">

    {{-- UPDATE STATUS --}}
    <div class="card">
      <div class="card-header"><span>Update Status & Pengiriman</span></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.pesanan.status', $pesanan->id) }}">
          @csrf @method('PUT')
          <div class="form-grid">
            <div class="field form-full">
              <label>Status Pesanan</label>
              <select name="status">
                <option value="pending"    {{ $pesanan->status==='pending'    ? 'selected':'' }}>Menunggu Konfirmasi</option>
                <option value="processing" {{ $pesanan->status==='processing' ? 'selected':'' }}>Sedang Diproses</option>
                <option value="completed"  {{ $pesanan->status==='completed'  ? 'selected':'' }}>Selesai</option>
                <option value="cancelled"  {{ $pesanan->status==='cancelled'  ? 'selected':'' }}>Dibatalkan</option>
              </select>
            </div>
            <div class="field">
              <label>No. Resi</label>
              <input type="text" name="no_resi" value="{{ $pesanan->no_resi ?? '' }}" placeholder="Masukkan nomor resi">
            </div>
            <div class="field">
              <label>Ongkos Kirim (Rp)</label>
              <input type="number" name="ongkir" value="{{ $pesanan->ongkir ?? 0 }}" min="0">
            </div>
            <div class="field form-full">
              <label>Keterangan Admin</label>
              <textarea name="keterangan_admin" placeholder="Catatan internal untuk pesanan ini...">{{ $pesanan->keterangan_admin ?? '' }}</textarea>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    {{-- TIMELINE --}}
    <div class="card">
      <div class="card-header"><span>Timeline Pesanan</span></div>
      <div class="card-body">
        @php
        $steps = [
          'pending'    => ['Pesanan Diterima',  'Menunggu konfirmasi admin'],
          'processing' => ['Sedang Diproses',   'Pesanan sedang disiapkan'],
          'completed'  => ['Selesai',           'Pesanan telah diterima pemesan'],
        ];
        $order = ['pending','processing','completed'];
        $curr  = array_search($pesanan->status, $order);
        @endphp
        @foreach($steps as $key => [$label, $desc])
        @php $idx = array_search($key, $order); $done = ($idx !== false && $curr !== false && $idx <= $curr && $pesanan->status !== 'cancelled'); @endphp
        <div style="display:flex;gap:14px;margin-bottom:16px;opacity:{{ ($pesanan->status==='cancelled' || $curr === false || $idx > $curr) ? '0.3' : '1' }};">
          <div style="width:34px;height:34px;border-radius:50%;background:{{ $done ? 'var(--gold)' : 'var(--bg2)' }};display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:{{ $done ? 'white' : 'var(--text-sub)' }};flex-shrink:0;">
            {{ $idx + 1 }}
          </div>
          <div style="padding-top:6px;">
            <div style="font-size:13px;font-weight:500;">{{ $label }}</div>
            <div style="font-size:11px;color:var(--text-sub);">{{ $desc }}</div>
          </div>
        </div>
        @endforeach
        @if($pesanan->status === 'cancelled')
        <div style="display:flex;gap:14px;">
          <div style="width:34px;height:34px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#b91c1c;flex-shrink:0;">X</div>
          <div style="padding-top:6px;">
            <div style="font-size:13px;font-weight:500;color:#b91c1c;">Dibatalkan</div>
            <div style="font-size:11px;color:var(--text-sub);">Pesanan telah dibatalkan</div>
          </div>
        </div>
        @endif
      </div>
    </div>

  </div>
</div>
@endsection
