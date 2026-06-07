<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    public function index()
    {
        $produk = Produk::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.products', compact('produk'));
    }
    
    public function create()
    {
        return view('admin.products-create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('products', 'public');
        }
        
        $galeriPaths = [];
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                if ($file) {
                    $galeriPaths[] = $file->store('products/gallery', 'public');
                }
            }
        }
        
        Produk::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'harga_coret' => $request->harga_coret,
            'gambar' => $gambarPath,
            'galeri' => json_encode($galeriPaths),
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }
    
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.products-edit', compact('produk'));
    }
    
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        
        $gambarPath = $produk->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('products', 'public');
        }
        
        $galeriPaths = json_decode($produk->galeri, true) ?? [];
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                if ($file) {
                    $galeriPaths[] = $file->store('products/gallery', 'public');
                }
            }
        }
        
        // Remove deleted gallery images
        if ($request->has('delete_galeri')) {
            $deletedIndices = explode(',', $request->delete_galeri);
            foreach ($deletedIndices as $index) {
                if (isset($galeriPaths[$index]) && Storage::disk('public')->exists($galeriPaths[$index])) {
                    Storage::disk('public')->delete($galeriPaths[$index]);
                }
                unset($galeriPaths[$index]);
            }
            $galeriPaths = array_values($galeriPaths);
        }
        
        $produk->update([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'harga_coret' => $request->harga_coret,
            'gambar' => $gambarPath,
            'galeri' => json_encode($galeriPaths),
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diupdate');
    }
    
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }
        
        $galeri = json_decode($produk->galeri, true) ?? [];
        foreach ($galeri as $gambar) {
            if (Storage::disk('public')->exists($gambar)) {
                Storage::disk('public')->delete($gambar);
            }
        }
        
        $produk->delete();
        
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }
}