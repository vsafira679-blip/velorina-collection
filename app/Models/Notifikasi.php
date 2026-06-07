<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';

    protected $fillable = [
        'user_id', 'judul', 'pesan', 'tipe', 'pesanan_id', 'dibaca',
    ];

    protected $casts = [
        'dibaca' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    // ── Kirim notif ke user ──────────────────────────────────
    public static function kirim(int $userId, string $judul, string $pesan, string $tipe = 'pesanan', ?int $pesananId = null): void
    {
        self::create([
            'user_id'    => $userId,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'tipe'       => $tipe,
            'pesanan_id' => $pesananId,
            'dibaca'     => false,
        ]);
    }

    // ── Label warna per tipe ─────────────────────────────────
    public function getWarnaTipeAttribute(): string
    {
        return match($this->tipe) {
            'pesanan' => '#C6A15B',
            'promo'   => '#6B4C2A',
            'info'    => '#2563EB',
            default   => '#8B7E6E',
        };
    }

    public function getIkonTipeAttribute(): string
    {
        return match($this->tipe) {
            'pesanan' => 'order',
            'promo'   => 'tag',
            'info'    => 'info',
            default   => 'bell',
        };
    }
}