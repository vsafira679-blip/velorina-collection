<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    public function index()
    {
        $settings = [
            'primary_color'   => Setting::get('primary_color', '#2C2C2C'),
            'secondary_color' => Setting::get('secondary_color', '#C6A15B'),
            'background_color'=> Setting::get('background_color', '#F9EFDD'),
            'sidebar_color'   => Setting::get('sidebar_color', '#E8DDD0'),
            'card_color'      => Setting::get('card_color', '#FFFFFF'),
            'shop_name'       => Setting::get('shop_name', 'Velorina Collection'),
            'shop_whatsapp'   => Setting::get('shop_whatsapp', '62812289047'),
            'shop_address'    => Setting::get('shop_address', 'Jakarta, Indonesia'),
            'hero_image'      => Setting::get('hero_image'),
            'about_image'     => Setting::get('about_image'),
            'logo'            => Setting::get('logo'),
            // Promo 1
            'promo_title'     => Setting::get('promo_title', 'Diskon 20% Untuk Pengguna Baru'),
            'promo_desc'      => Setting::get('promo_desc', 'Daftar sekarang dan dapatkan diskon langsung untuk pembelian pertamamu!'),
            'promo_badge'     => Setting::get('promo_badge', '20% OFF'),
            'promo_image'     => Setting::get('promo_image'),
            // Promo 2
            'promo2_title'    => Setting::get('promo2_title', 'Premium Mukena Series'),
            'promo2_desc'     => Setting::get('promo2_desc', "Koleksi pilihan dengan harga terbaik.\nNyaman digunakan untuk beribadah setiap hari."),
            'promo2_badge'    => Setting::get('promo2_badge', '20% OFF'),
            'promo2_image'    => Setting::get('promo2_image'),
            // Promo 3
            'promo3_title'    => Setting::get('promo3_title', 'Koleksi Hijab Terbaru'),
            'promo3_desc'     => Setting::get('promo3_desc', "Tampil stylish dengan koleksi hijab terbaru kami.\nDesain modern, bahan premium, harga terjangkau."),
            'promo3_badge'    => Setting::get('promo3_badge', '15% OFF'),
            'promo3_image'    => Setting::get('promo3_image'),
        ];
        
        return view('admin.settings', compact('settings'));
    }
    
    public function updateColors(Request $request)
    {
        Setting::set('primary_color',    $request->primary_color);
        Setting::set('secondary_color',  $request->secondary_color);
        Setting::set('background_color', $request->background_color);
        Setting::set('sidebar_color',    $request->sidebar_color);
        Setting::set('card_color',       $request->card_color);
        
        return back()->with('success', 'Warna berhasil diupdate');
    }
    
    public function updateGeneral(Request $request)
    {
        Setting::set('shop_name',      $request->shop_name);
        Setting::set('shop_whatsapp',  $request->shop_whatsapp);
        Setting::set('shop_address',   $request->shop_address);
        
        return back()->with('success', 'Informasi toko berhasil diupdate');
    }
    
    public function updateMedia(Request $request)
    {
        // Hero image
        if ($request->hasFile('hero_image')) {
            $old = Setting::get('hero_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('hero_image', $request->file('hero_image')->store('settings', 'public'));
        }

        // About image
        if ($request->hasFile('about_image')) {
            $old = Setting::get('about_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('about_image', $request->file('about_image')->store('settings', 'public'));
        }

        // Logo
        if ($request->hasFile('logo')) {
            $old = Setting::get('logo');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('logo', $request->file('logo')->store('settings', 'public'));
        }

        // Promo 1
        if ($request->hasFile('promo_image')) {
            $old = Setting::get('promo_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('promo_image', $request->file('promo_image')->store('settings', 'public'));
        }
        Setting::set('promo_title', $request->promo_title);
        Setting::set('promo_desc',  $request->promo_desc);
        Setting::set('promo_badge', $request->promo_badge);

        // Promo 2
        if ($request->hasFile('promo2_image')) {
            $old = Setting::get('promo2_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('promo2_image', $request->file('promo2_image')->store('settings', 'public'));
        }
        Setting::set('promo2_title', $request->promo2_title);
        Setting::set('promo2_desc',  $request->promo2_desc);
        Setting::set('promo2_badge', $request->promo2_badge);

        // Promo 3
        if ($request->hasFile('promo3_image')) {
            $old = Setting::get('promo3_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('promo3_image', $request->file('promo3_image')->store('settings', 'public'));
        }
        Setting::set('promo3_title', $request->promo3_title);
        Setting::set('promo3_desc',  $request->promo3_desc);
        Setting::set('promo3_badge', $request->promo3_badge);

        // Remove flags
        if ($request->has('remove_hero')) {
            $old = Setting::get('hero_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('hero_image', null);
        }
        if ($request->has('remove_about')) {
            $old = Setting::get('about_image');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('about_image', null);
        }
        if ($request->has('remove_logo')) {
            $old = Setting::get('logo');
            if ($old && Storage::disk('public')->exists($old)) Storage::disk('public')->delete($old);
            Setting::set('logo', null);
        }
        
        return back()->with('success', 'Media berhasil diupdate');
    }
}