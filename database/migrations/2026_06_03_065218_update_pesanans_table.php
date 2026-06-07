<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Update tabel pesanans ─────────────────────────
        Schema::table('pesanans', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanans', 'nomor_pesanan')) {
                $table->string('nomor_pesanan', 20)->unique()->after('id');
            }
            if (!Schema::hasColumn('pesanans', 'nama_penerima')) {
                $table->string('nama_penerima')->after('nomor_pesanan');
            }
            if (!Schema::hasColumn('pesanans', 'no_hp')) {
                $table->string('no_hp', 20)->after('nama_penerima');
            }
            if (!Schema::hasColumn('pesanans', 'alamat')) {
                $table->text('alamat')->after('no_hp');
            }
            if (!Schema::hasColumn('pesanans', 'ekspedisi')) {
                $table->string('ekspedisi', 50)->default('JNE')->after('alamat');
            }
            if (!Schema::hasColumn('pesanans', 'catatan')) {
                $table->text('catatan')->nullable()->after('ekspedisi');
            }
            if (!Schema::hasColumn('pesanans', 'subtotal')) {
                $table->unsignedBigInteger('subtotal')->default(0)->after('catatan');
            }
            if (!Schema::hasColumn('pesanans', 'diskon')) {
                $table->unsignedBigInteger('diskon')->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('pesanans', 'diskon_label')) {
                $table->string('diskon_label')->nullable()->after('diskon');
            }
            if (!Schema::hasColumn('pesanans', 'total')) {
                $table->unsignedBigInteger('total')->default(0)->after('diskon_label');
            }
            if (!Schema::hasColumn('pesanans', 'status')) {
                $table->enum('status', ['pending','processing','shipped','completed','cancelled'])
                      ->default('pending')->after('total');
            }
        });

        // ── 2. Buat ulang tabel detail_pesanans ─────────────
        Schema::dropIfExists('detail_pesanans');
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')
                  ->constrained('pesanans')
                  ->onDelete('cascade');
            $table->string('nama_produk');
            $table->string('slug_produk')->nullable();
            $table->string('kategori')->nullable();
            $table->string('gambar')->nullable();
            $table->string('ukuran')->default('-');
            $table->string('warna')->default('-');
            $table->unsignedInteger('jumlah')->default(1);
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');

        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_pesanan', 'nama_penerima', 'no_hp', 'alamat',
                'ekspedisi', 'catatan', 'subtotal', 'diskon',
                'diskon_label', 'total', 'status',
            ]);
        });
    }
};