@extends('layouts.admin')

@section('title', 'Testimoni')
@section('subtitle', 'Kelola testimoni pelanggan')

@section('content')

{{-- Form Tambah/Edit --}}
<div class="card" id="formCard" style="{{ isset($edit) ? '' : 'display:none' }}">
  <div class="card-header">
    <span id="formTitle">{{ isset($edit) ? 'Edit Testimoni' : 'Tambah Testimoni' }}</span>
    <button onclick="toggleForm()" class="btn-secondary">✕ Tutup</button>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ isset($edit) ? url('admin/testimoni/'.$edit->id) : url('admin/testimoni/tambah') }}">
      @csrf
      @if(isset($edit)) @method('PUT') @endif
      <div class="form-grid">
        <div class="field">
          <label>Nama *</label>
          <input type="text" name="name" value="{{ old('name', $edit->name ?? '') }}" placeholder="cth: Siti Rahayu" required>
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email', $edit->email ?? '') }}" placeholder="email@contoh.com">
        </div>
        <div class="field">
          <label>Kota</label>
          <input type="text" name="kota" value="{{ old('kota', $edit->kota ?? '') }}" placeholder="cth: Jakarta">
        </div>
        <div class="field">
          <label>Produk Dibeli</label>
          <input type="text" name="produk" value="{{ old('produk', $edit->produk ?? '') }}" placeholder="cth: Gamis Syari Premium">
        </div>
        <div class="field form-full">
          <label>Rating</label>
          <div class="stars-input" id="starsInput">
            <span onclick="setRating(1)" class="{{ (old('rating',$edit->rating??5))>=1?'active':'' }}">★</span>
            <span onclick="setRating(2)" class="{{ (old('rating',$edit->rating??5))>=2?'active':'' }}">★</span>
            <span onclick="setRating(3)" class="{{ (old('rating',$edit->rating??5))>=3?'active':'' }}">★</span>
            <span onclick="setRating(4)" class="{{ (old('rating',$edit->rating??5))>=4?'active':'' }}">★</span>
            <span onclick="setRating(5)" class="{{ (old('rating',$edit->rating??5))>=5?'active':'' }}">★</span>
          </div>
          <input type="hidden" name="rating" id="ratingVal" value="{{ old('rating', $edit->rating ?? 5) }}">
        </div>
        <div class="field form-full">
          <label>Pesan Testimoni *</label>
          <textarea name="message" placeholder="Isi testimoni pelanggan..." required>{{ old('message', $edit->message ?? '') }}</textarea>
        </div>
        <div class="field form-full">
          <label>Status</label>
          <select name="status">
            <option value="approved" {{ old('status',$edit->status??'approved')=='approved'?'selected':'' }}>✅ Approved (Tampil di Website)</option>
            <option value="pending" {{ old('status',$edit->status??'')=='pending'?'selected':'' }}>⏳ Pending (Tidak Tampil)</option>
          </select>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-save">{{ isset($edit) ? 'Update Testimoni' : 'Simpan Testimoni' }}</button>
          <button type="button" onclick="toggleForm()" class="btn-secondary">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Daftar Testimoni --}}
<div class="card">
  <div class="card-header">
    <span>Daftar Testimoni ({{ $testimoni->count() }})</span>
    <button onclick="toggleForm()" class="btn-primary" id="addBtn">+ Tambah Testimoni</button>
  </div>
  <div style="overflow-x:auto;">
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Produk</th>
          <th>Rating</th>
          <th>Pesan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($testimoni as $t)
        <tr>
          <td>
            <div style="font-weight:500;">{{ $t->name ?? '-' }}</div>
            <div style="font-size:11px;color:var(--text-sub);">{{ $t->email ?? '' }}</div>
          </td>
          <td style="font-size:12px;">{{ $t->produk ?? '-' }}</td>
          <td><span style="color:var(--gold);">{{ str_repeat('★', $t->rating ?? 5) }}</span></td>
          <td style="max-width:200px;font-size:12px;color:var(--text-sub);font-style:italic;">"{{ Str::limit($t->message, 60) }}"</td>
          <td>
            @if(($t->status ?? 'approved') === 'approved')
              <span class="badge badge-new"> Approved</span>
            @else
              <span class="badge badge-hot"> Pending</span>
            @endif
          </td>
          <td>
            <a href="{{ url('admin/testimoni/'.$t->id.'/edit') }}" class="btn-edit">Edit</a>
            <form method="POST" action="{{ url('admin/testimoni/'.$t->id) }}" style="display:inline;" onsubmit="return confirm('Hapus testimoni ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-sub);">Belum ada testimoni.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
function toggleForm(){
  const card = document.getElementById('formCard');
  card.style.display = card.style.display === 'none' ? 'block' : 'none';
  if(card.style.display === 'block') card.scrollIntoView({behavior:'smooth'});
}
let rating = {{ old('rating', isset($edit) ? $edit->rating : 5) }};
function setRating(n){
  rating = n;
  document.getElementById('ratingVal').value = n;
  document.querySelectorAll('.stars-input span').forEach((s,i)=>{
    s.classList.toggle('active', i < n);
  });
}
</script>
@endsection