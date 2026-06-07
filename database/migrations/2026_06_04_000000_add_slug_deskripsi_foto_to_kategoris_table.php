<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            if (!Schema::hasColumn('kategoris', 'slug')) {
                $table->string('slug')->nullable()->after('nama');
            }
            if (!Schema::hasColumn('kategoris', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('kategoris', 'foto')) {
                $table->string('foto')->nullable()->after('deskripsi');
            }
        });

        $kategoris = DB::table('kategoris')->get();
        foreach ($kategoris as $kategori) {
            $slug = Str::slug($kategori->nama ?: 'kategori');
            if (empty($slug)) {
                $slug = 'kategori-' . $kategori->id;
            }

            $originalSlug = $slug;
            $count = 1;
            while (DB::table('kategoris')->where('slug', $slug)->where('id', '!=', $kategori->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }

            DB::table('kategoris')->where('id', $kategori->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            if (Schema::hasColumn('kategoris', 'foto')) {
                $table->dropColumn('foto');
            }
            if (Schema::hasColumn('kategoris', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
            if (Schema::hasColumn('kategoris', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
