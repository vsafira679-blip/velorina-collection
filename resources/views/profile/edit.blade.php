@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="page-header">
    <h2><i class="fas fa-edit"></i> Edit Produk</h2>
    <a href="{{ route('admin.products') }}" class="btn-primary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $produk->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="form-group"><label>Nama Produk</label><input type="text" name="nama" class="form-control" value="{{ $produk->nama }}" required></div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option {{ $produk->kategori=='Hijab'?'selected':'' }}>Hijab</option>
                        <option {{ $produk->kategori=='Mukena'?'selected':'' }}>Mukena</option>
                        <option {{ $produk->kategori=='Daily Wear'?'selected':'' }}>Daily Wear</option>
                        <option {{ $produk->kategori=='Set Outfit'?'selected':'' }}>Set Outfit</option>
                        <option {{ $produk->kategori=='Special'?'selected':'' }}>Special</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="form-group"><label>Harga</label><input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required></div>
                <div class="form-group"><label>Harga Coret</label><input type="number" name="harga_coret" class="form-control" value="{{ $produk->harga_coret }}"></div>
            </div>
            <div class="row">
                <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" value="{{ $produk->stok }}"></div>
                <div class="form-group"><label>URL Gambar</label><input type="text" name="gambar" class="form-control" value="{{ $produk->gambar }}"></div>
            </div>
            <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3">{{ $produk->deskripsi }}</textarea></div>
            <div class="form-group"><label><input type="checkbox" name="is_active" value="1" {{ $produk->is_active?'checked':'' }}> Aktifkan produk</label></div>
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Update</button>
        </form>
    </div>
</div>
@endsection