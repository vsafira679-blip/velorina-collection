<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    public function index()
    {
        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');
        $totalTerjual = Produk::sum('terjual');
        $totalPendapatan = Produk::sum('terjual') * 189000;
        $lowStock = Produk::where('stok', '<=', 5)->get();
        $recentOrders = Pesanan::orderBy('created_at', 'desc')->limit(5)->get();
        $pendingTestimonials = Testimonial::where('status', 'pending')->count();
        
        return view('admin.index', compact(
            'totalProduk', 'totalStok', 'totalTerjual', 'totalPendapatan',
            'lowStock', 'recentOrders', 'pendingTestimonials'
        ));
    }
}