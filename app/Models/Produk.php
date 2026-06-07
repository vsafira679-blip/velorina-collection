<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Produk extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'nama', 'slug', 'kategori', 'harga', 'harga_coret',
        'deskripsi', 'stok', 'ukuran', 'harga_per_ukuran',
        'gambar', 'galeri', 'is_active', 'is_best_seller',
    ];

    protected $casts = [
        'galeri'           => 'array',
        'harga_per_ukuran' => 'array',
        'is_active'        => 'boolean',
        'is_best_seller'   => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($produk) {
            if (empty($produk->slug)) {
                $slugAsli = Str::slug($produk->nama);
                $slug     = $slugAsli;
                $counter  = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $slugAsli . '-' . $counter;
                    $counter++;
                }
                $produk->slug = $slug;
            }
        });
    }

    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getDiskonAttribute()
    {
        if ($this->harga_coret && $this->harga_coret > $this->harga) {
            return round((($this->harga_coret - $this->harga) / $this->harga_coret) * 100);
        }
        return 0;
    }

    /**
     * Ambil harga untuk ukuran tertentu.
     * Kalau tidak ada harga khusus, pakai harga default.
     */
    public function hargaUntukUkuran(string $ukuran): int
    {
        $hargaPerUkuran = $this->harga_per_ukuran ?? [];
        return isset($hargaPerUkuran[$ukuran]) && $hargaPerUkuran[$ukuran] > 0
            ? (int) $hargaPerUkuran[$ukuran]
            : (int) $this->harga;
    }
}