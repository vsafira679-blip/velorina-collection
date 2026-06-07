<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, textarea
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            // ========== PROMO 1 ==========
            ['key' => 'promo_title', 'value' => 'Get 20% Off for New Members', 'type' => 'text'],
            ['key' => 'promo_desc', 'value' => 'Sign up now and receive an instant discount on your very first purchase!', 'type' => 'textarea'],
            ['key' => 'promo_badge', 'value' => '20% OFF', 'type' => 'text'],
            ['key' => 'promo_image', 'value' => null, 'type' => 'image'],
            
            // ========== PROMO 2 ==========
            ['key' => 'promo2_title', 'value' => 'Premium Mukena Series', 'type' => 'text'],
            ['key' => 'promo2_desc', 'value' => "Curated selection at the best prices.\nComfortably designed for your daily prayers.", 'type' => 'textarea'],
            ['key' => 'promo2_badge', 'value' => '20% OFF', 'type' => 'text'],
            ['key' => 'promo2_image', 'value' => null, 'type' => 'image'],
            
            // ========== PROMO 3 ==========
            ['key' => 'promo3_title', 'value' => 'Koleksi Terbaru Telah Hadir', 'type' => 'text'],
            ['key' => 'promo3_desc', 'value' => 'Temukan gamis, mukena, dan hijab pilihan dengan desain anggun, bahan nyaman, dan warna-warna favorit yang siap melengkapi penampilanmu!', 'type' => 'textarea'],
            ['key' => 'promo3_badge', 'value' => '15% OFF', 'type' => 'text'],
            ['key' => 'promo3_image', 'value' => null, 'type' => 'image'],
            
            // ========== ABOUT SECTION ==========
            ['key' => 'about_image', 'value' => null, 'type' => 'image'],
            ['key' => 'about_text_1', 'value' => 'Velorina Collection hadir untuk memenuhi kebutuhan busana muslimah modern yang tetap syar\'i, stylish, dan nyaman.', 'type' => 'textarea'],
            ['key' => 'about_text_2', 'value' => 'Didirikan tahun 2024, kini dengan kepercayaan lebih dari 2.000 pelanggan setia, Velorina terus menghadirkan koleksi terbaru.', 'type' => 'textarea'],
            ['key' => 'about_text_3', 'value' => 'Setiap koleksi kami dipilih dengan cermat untuk memastikan kualitas bahan dan pengerjaan terbaik. Kami percaya bahwa kesederhanaan tidak boleh mengorbankan gaya, itulah mengapa kami menghadirkan desain yang elegan dan nyaman untuk pemakaian sehari-hari, acara spesial, dan segala aktivitas lainnya.', 'type' => 'textarea'],
            
            // ========== HERO ==========
            ['key' => 'hero_image', 'value' => null, 'type' => 'image'],
            
            // ========== SHOP SETTINGS ==========
            ['key' => 'logo', 'value' => null, 'type' => 'image'],
            ['key' => 'shop_name', 'value' => 'Velorina Collection', 'type' => 'text'],
            ['key' => 'shop_whatsapp', 'value' => '62812289047', 'type' => 'text'],
            ['key' => 'shop_address', 'value' => 'SMK Negeri 1 Bangsri, Jepara', 'type' => 'textarea'],
            
            // ========== COLOR SETTINGS ==========
            ['key' => 'primary_color', 'value' => '#2C2416', 'type' => 'color'],
            ['key' => 'secondary_color', 'value' => '#C6A15B', 'type' => 'color'],
            ['key' => 'background_color', 'value' => '#F5F0E8', 'type' => 'color'],
            ['key' => 'sidebar_color', 'value' => '#EDE6D8', 'type' => 'color'],
            ['key' => 'card_color', 'value' => '#FFFFFF', 'type' => 'color'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};