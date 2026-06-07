<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = Pesanan::query();
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $pesanan = $query->orderBy('created_at', 'desc')->paginate(10);
        
        $counts = [
            'all' => Pesanan::count(),
            'pending' => Pesanan::where('status', 'pending')->count(),
            'processing' => Pesanan::where('status', 'processing')->count(),
            'completed' => Pesanan::where('status', 'completed')->count(),
            'cancelled' => Pesanan::where('status', 'cancelled')->count(),
        ];
        
        return view('admin.orders', compact('pesanan', 'status', 'counts'));
    }
    
    public function show($id)
    {
        $order = Pesanan::findOrFail($id);
        return response()->json($order);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $order = Pesanan::findOrFail($id);
        $order->update(['status' => $request->status]);
        
        return back()->with('success', 'Status pesanan berhasil diupdate');
    }
    
    public function destroy($id)
    {
        Pesanan::destroy($id);
        return back()->with('success', 'Pesanan berhasil dihapus');
    }
}