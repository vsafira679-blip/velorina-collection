<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('judul');
            $table->text('pesan');
            $table->string('tipe')->default('pesanan'); // pesanan, promo, info
            $table->unsignedBigInteger('pesanan_id')->nullable();
            $table->boolean('dibaca')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pesanan_id')->references('id')->on('pesanans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};