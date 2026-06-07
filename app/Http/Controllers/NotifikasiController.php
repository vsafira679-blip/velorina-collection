<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ── Ambil notif untuk dropdown navbar ───────────────────
    public function index()
    {
        $notifs = Notifikasi::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->get();

        $unread = Notifikasi::where('user_id', Auth::id())
                            ->where('dibaca', false)
                            ->count();

        return response()->json([
            'notifs'  => $notifs,
            'unread'  => $unread,
        ]);
    }

    // ── Tandai satu notif sebagai dibaca ────────────────────
    public function read($id)
    {
        Notifikasi::where('id', $id)
                  ->where('user_id', Auth::id())
                  ->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }

    // ── Tandai semua sebagai dibaca ─────────────────────────
    public function readAll()
    {
        Notifikasi::where('user_id', Auth::id())
                  ->where('dibaca', false)
                  ->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }

    // ── Jumlah notif belum dibaca (untuk badge navbar) ──────
    public function count()
    {
        $count = Notifikasi::where('user_id', Auth::id())
                           ->where('dibaca', false)
                           ->count();

        return response()->json(['count' => $count]);
    }
}