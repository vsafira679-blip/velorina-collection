<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    protected $fillable = ['jenis', 'jumlah', 'kategori', 'keterangan', 'tanggal'];
}