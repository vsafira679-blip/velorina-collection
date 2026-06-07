<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id', 
        'product_id', 
        'qty', 
        'ukuran', 
        'warna',
        'catatan'  // <-- TAMBAHKAN INI
    ];

    public function product()
    {
        // Perhatikan: foreign key 'product_id' mengarah ke tabel 'produks'
        return $this->belongsTo(Produk::class, 'product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}