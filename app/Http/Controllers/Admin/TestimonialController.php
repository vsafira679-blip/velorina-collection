<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Testimonial::query();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $testimoni = $query->orderBy('created_at', 'desc')->get();

        $counts = [
            'all'      => Testimonial::count(),
            'pending'  => Testimonial::where('status', 'pending')->count(),
            'approved' => Testimonial::where('status', 'approved')->count(),
        ];

        return view('admin.testimoni', compact('testimoni', 'status', 'counts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        Testimonial::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'kota'    => $request->kota,
            'produk'  => $request->produk,
            'rating'  => $request->rating,
            'message' => $request->message,
            'status'  => $request->status ?? 'approved',
        ]);

        return redirect('admin/testimoni')->with('success', 'Testimoni berhasil ditambahkan');
    }

    public function edit($id)
    {
        $testimoni = Testimonial::orderBy('created_at', 'desc')->get();
        $edit      = Testimonial::findOrFail($id);

        $counts = [
            'all'      => Testimonial::count(),
            'pending'  => Testimonial::where('status', 'pending')->count(),
            'approved' => Testimonial::where('status', 'approved')->count(),
        ];

        return view('admin.testimoni', compact('testimoni', 'edit', 'counts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        $testimoni = Testimonial::findOrFail($id);
        $testimoni->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'kota'    => $request->kota,
            'produk'  => $request->produk,
            'rating'  => $request->rating,
            'message' => $request->message,
            'status'  => $request->status ?? 'approved',
        ]);

        return redirect('admin/testimoni')->with('success', 'Testimoni berhasil diupdate');
    }

    public function approve($id)
    {
        $testimoni = Testimonial::findOrFail($id);
        $testimoni->update(['status' => 'approved']);

        return back()->with('success', 'Testimoni berhasil disetujui');
    }

    public function destroy($id)
    {
        Testimonial::destroy($id);
        return redirect('admin/testimoni')->with('success', 'Testimoni berhasil dihapus');
    }
}