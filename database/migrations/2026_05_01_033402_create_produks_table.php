<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('nama');
            $table->string('foto')->nullable()->after('slug');
            $table->string('deskripsi')->nullable()->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->dropColumn(['slug', 'foto', 'deskripsi']);
        });
    }
};