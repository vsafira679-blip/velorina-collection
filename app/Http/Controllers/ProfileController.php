<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function getSettings(): array
    {
        $settings = [];
        foreach (Setting::all() as $s) {
            $settings[$s->key] = $s->value;
        }
        return $settings;
    }

    // ── Halaman profile ─────────────────────────────────────
    public function index()
    {
        $user     = Auth::user();
        $pesanans = Pesanan::where('user_id', $user->id)
                           ->with('details')          // ← load detail produk
                           ->orderBy('created_at', 'desc')
                           ->get();
        $settings = $this->getSettings();
        return view('profile', compact('user', 'pesanans', 'settings'));
    }

    // ── Update info dasar ───────────────────────────────────
    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:20',
        ]);
        $user->name  = $request->name;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;
        $user->save();
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // ── Ganti password ──────────────────────────────────────
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);
        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        return back()->with('success_password', 'Password berhasil diperbarui.');
    }
}