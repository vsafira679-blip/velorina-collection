<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $table = 'testimonials';

    protected $fillable = ['name', 'email', 'kota', 'produk', 'rating', 'message', 'status'];

    protected $casts = [
        'rating' => 'integer'
    ];
}