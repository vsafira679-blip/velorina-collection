@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard Admin</h2>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <h2 class="mb-0">{{ \App\Models\Produk::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Pesanan</h5>
                <h2 class="mb-0">{{ \App\Models\Pesanan::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total User</h5>
                <h2 class="mb-0">{{ \App\Models\User::count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5>Menu Cepat</h5>
    </div>
    <div class="card-body">
        <a href="{{ url('/admin/produk') }}" class="btn btn-dark me-2">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
        <a href="{{ url('/admin/produk') }}" class="btn btn-outline-dark">
            <i class="fas fa-box"></i> Kelola Produk
        </a>
    </div>
</div>
@endsection