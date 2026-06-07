<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = ['nama', 'slug', 'deskripsi', 'foto', 'icon'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($kat) {
            $kat->slug = Str::slug($kat->nama);
        });
        static::updating(function ($kat) {
            $kat->slug = Str::slug($kat->nama);
        });
    }

    public function getJumlahProdukAttribute()
    {
        return Produk::where('kategori', $this->slug)->count();
    }
}