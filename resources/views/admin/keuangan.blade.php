@extends('layouts.admin')

@section('title', 'Keuangan')
@section('subtitle', 'Catat pemasukan & pengeluaran')

@section('content')

{{-- Stats --}}
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon">💰</div>
    <div class="stat-label">Total Pemasukan</div>
    <div class="stat-value" style="color:#2d7a45;font-size:20px;">Rp {{ number_format($totalMasuk ?? 0, 0, ',', '.') }}</div>
    <div class="stat-note">Semua pemasukan</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">💸</div>
    <div class="stat-label">Total Pengeluaran</div>
    <div class="stat-value" style="color:#c0392b;font-size:20px;">Rp {{ number_format($totalKeluar ?? 0, 0, ',', '.') }}</div>
    <div class="stat-note">Semua pengeluaran</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📊</div>
    <div class="stat-label">Saldo Bersih</div>
    <div class="stat-value" style="font-size:20px;color:{{ ($totalMasuk-$totalKeluar)>=0?'#2d7a45':'#c0392b' }}">
      Rp {{ number_format(($totalMasuk ?? 0) - ($totalKeluar ?? 0), 0, ',', '.') }}
    </div>
    <div class="stat-note">Pemasukan - Pengeluaran</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📅</div>
    <div class="stat-label">Transaksi Bulan Ini</div>
    <div class="stat-value">{{ $transaksiCount ?? 0 }}</div>
    <div class="stat-note">{{ now()->format('F Y') }}</div>
  </div>
</div>

{{-- Form Tambah --}}
<div class="card" id="formKeuangan" style="display:none;">
  <div class="card-header">
    <span>Tambah Transaksi</span>
    <button onclick="document.getElementById('formKeuangan').style.display='none'" class="btn-secondary">✕ Tutup</button>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ url('admin/keuangan/tambah') }}">
      @csrf
      <div class="form-grid">
        <div class="field">
          <label>Jenis Transaksi *</label>
          <select name="jenis" required>
            <option value="masuk">💰 Pemasukan</option>
            <option value="keluar">💸 Pengeluaran</option>
          </select>
        </div>
        <div class="field">
          <label>Jumlah (Rp) *</label>
          <input type="number" name="jumlah" placeholder="cth: 500000" min="0" required>
        </div>
        <div class="field">
          <label>Kategori</label>
          <select name="kategori">
            <option value="penjualan">Penjualan Produk</option>
            <option value="pembelian">Pembelian Stok</option>
            <option value="operasional">Operasional</option>
            <option value="gaji">Gaji</option>
            <option value="lainnya">Lainnya</option>
          </select>
        </div>
        <div class="field">
          <label>Tanggal *</label>
          <input type="date" name="tanggal" value="{{ now()->format('Y-m-d') }}" required>
        </div>
        <div class="field form-full">
          <label>Keterangan</label>
          <textarea name="keterangan" placeholder="cth: Penjualan gamis 3 pcs..."></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-save">Simpan Transaksi</button>
          <button type="button" onclick="document.getElementById('formKeuangan').style.display='none'" class="btn-secondary">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Grafik Bulanan - LINE CHART --}}
<div class="card">
  <div class="card-header">
    <span>📈 Grafik Keuangan Bulanan</span>
  </div>
  <div class="card-body">
    <canvas id="grafikKeuangan" height="80"></canvas>
  </div>
</div>

{{-- Tabel Transaksi --}}
<div class="card">
  <div class="card-header">
    <span>Riwayat Transaksi</span>
    <button onclick="document.getElementById('formKeuangan').style.display='block';document.getElementById('formKeuangan').scrollIntoView({behavior:'smooth'})" class="btn-primary">+ Tambah Transaksi</button>
  </div>
  <div style="overflow-x:auto;">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Jenis</th>
          <th>Kategori</th>
          <th>Keterangan</th>
          <th>Jumlah</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transaksi ?? [] as $t)
        <tr>
          <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}</td>
          <td>
            @if($t->jenis === 'masuk')
              <span class="badge badge-masuk">💰 Pemasukan</span>
            @else
              <span class="badge badge-keluar">💸 Pengeluaran</span>
            @endif
          </td>
          <td style="text-transform:capitalize;">{{ $t->kategori ?? '-' }}</td>
          <td style="font-size:12px;color:var(--text-sub);">{{ $t->keterangan ?? '-' }}</td>
          <td style="font-weight:500;color:{{ $t->jenis==='masuk'?'#2d7a45':'#c0392b' }}">
            {{ $t->jenis==='masuk'?'+':'-' }} Rp {{ number_format($t->jumlah, 0, ',', '.') }}
          </td>
          <td>
            <form method="POST" action="{{ url('admin/keuangan/'.$t->id) }}" style="display:inline;" onsubmit="return confirm('Hapus transaksi ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-sub);">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('grafikKeuangan').getContext('2d');
const labels = {!! json_encode($grafikLabel ?? ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']) !!};
const dataMasuk = {!! json_encode($grafikMasuk ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};
const dataKeluar = {!! json_encode($grafikKeluar ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};

new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      {
        label: 'Pemasukan',
        data: dataMasuk,
        borderColor: '#2d7a45',
        backgroundColor: 'rgba(45,122,69,.08)',
        borderWidth: 2.5,
        pointBackgroundColor: '#2d7a45',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7,
        fill: true,
        tension: 0.4
      },
      {
        label: 'Pengeluaran',
        data: dataKeluar,
        borderColor: '#c0392b',
        backgroundColor: 'rgba(192,57,43,.08)',
        borderWidth: 2.5,
        pointBackgroundColor: '#c0392b',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7,
        fill: true,
        tension: 0.4
      }
    ]
  },
  options: {
    responsive: true,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { position: 'top', labels: { usePointStyle: true, pointStyleWidth: 10, padding: 20 } },
      tooltip: {
        callbacks: {
          label: ctx => ' ' + ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID')
        }
      }
    },
    scales: {
      x: { grid: { color: 'rgba(0,0,0,.05)' } },
      y: {
        beginAtZero: true,
        grid: { color: 'rgba(0,0,0,.05)' },
        ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }
      }
    }
  }
});
</script>
@endsection