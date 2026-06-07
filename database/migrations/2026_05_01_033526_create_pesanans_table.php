<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesanans')) {
            Schema::create('pesanans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('nama_produk')->nullable();
                $table->string('slug_produk')->nullable();
                $table->string('warna')->nullable();
                $table->string('ukuran')->nullable();
                $table->integer('jumlah')->default(1);
                $table->bigInteger('harga')->default(0);
                $table->bigInteger('diskon')->default(0);
                $table->bigInteger('total')->default(0);
                $table->text('catatan')->nullable();
                $table->text('alamat')->nullable();
                $table->string('no_hp')->nullable();
                $table->string('kode_pesanan')->nullable();
                $table->enum('status', ['pending','processing','completed','cancelled'])->default('pending');
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};