<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Perbaiki tabel pesanans ───────────────────────────
        Schema::table('pesanans', function (Blueprint $table) {

            // Tambah kolom yang belum ada
            if (!Schema::hasColumn('pesanans', 'nomor_pesanan'))
                $table->string('nomor_pesanan')->nullable()->after('id');

            if (!Schema::hasColumn('pesanans', 'nama_penerima'))
                $table->string('nama_penerima')->nullable()->after('nomor_pesanan');

            if (!Schema::hasColumn('pesanans', 'ekspedisi'))
                $table->string('ekspedisi')->nullable()->after('alamat');

            if (!Schema::hasColumn('pesanans', 'subtotal'))
                $table->bigInteger('subtotal')->default(0)->after('ekspedisi');

            if (!Schema::hasColumn('pesanans', 'diskon_label'))
                $table->string('diskon_label')->nullable()->after('diskon');

            if (!Schema::hasColumn('pesanans', 'metode_bayar'))
                $table->string('metode_bayar')->nullable();

            if (!Schema::hasColumn('pesanans', 'no_resi'))
                $table->string('no_resi')->nullable();

            if (!Schema::hasColumn('pesanans', 'ongkir'))
                $table->bigInteger('ongkir')->default(0);

            if (!Schema::hasColumn('pesanans', 'keterangan_admin'))
                $table->text('keterangan_admin')->nullable();

            // Tambah nilai 'shipped' ke enum status kalau belum ada
            // (MySQL: ubah kolom enum)
            $table->enum('status', [
                'pending', 'processing', 'shipped', 'completed', 'cancelled'
            ])->default('pending')->change();
        });

        // ── 2. Buat tabel detail_pesanans kalau belum ada ────────
        if (!Schema::hasTable('detail_pesanans')) {
            Schema::create('detail_pesanans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pesanan_id');
                $table->string('nama_produk');
                $table->string('slug_produk')->nullable();
                $table->string('kategori')->nullable();
                $table->string('gambar')->nullable();
                $table->string('ukuran')->nullable()->default('-');
                $table->string('warna')->nullable()->default('-');
                $table->integer('jumlah')->default(1);
                $table->bigInteger('harga_satuan')->default(0);
                $table->bigInteger('subtotal')->default(0);
                $table->timestamps();

                $table->foreign('pesanan_id')
                      ->references('id')
                      ->on('pesanans')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');

        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_pesanan', 'nama_penerima', 'ekspedisi',
                'subtotal', 'diskon_label', 'metode_bayar',
                'no_resi', 'ongkir', 'keterangan_admin',
            ]);
        });
    }
};