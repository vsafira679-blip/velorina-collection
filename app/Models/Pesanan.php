<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';
    protected $fillable = [
        'user_id', 'nomor_pesanan', 'kode_pesanan',
        'nama_penerima', 'no_hp', 'alamat',
        'ekspedisi', 'no_resi', 'ongkir',
        'catatan', 'keterangan_admin',
        'subtotal', 'diskon', 'diskon_label',
        'total', 'total_harga', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function getTotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getSubtotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getDiskonFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->diskon, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu Konfirmasi',
            'processing' => 'Sedang Diproses',
            'shipped'    => 'Dikirim',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
            default      => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => '#C6A15B',
            'processing' => '#2563EB',
            'shipped'    => '#7C3AED',
            'completed'  => '#2d7a45',
            'cancelled'  => '#b91c1c',
            default      => '#8B7E6E',
        };
    }

    public function getStatusBgAttribute(): string
    {
        return match($this->status) {
            'pending'    => '#fef3e7',
            'processing' => '#eff6ff',
            'shipped'    => '#f5f3ff',
            'completed'  => '#f0fdf4',
            'cancelled'  => '#fef2f2',
            default      => '#f9fafb',
        };
    }
}
