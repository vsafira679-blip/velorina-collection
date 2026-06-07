<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanans', 'kode_pesanan'))
                $table->string('kode_pesanan')->nullable()->after('nomor_pesanan');
            if (!Schema::hasColumn('pesanans', 'no_resi'))
                $table->string('no_resi')->nullable()->after('ekspedisi');
            if (!Schema::hasColumn('pesanans', 'ongkir'))
                $table->unsignedBigInteger('ongkir')->default(0)->after('no_resi');
            if (!Schema::hasColumn('pesanans', 'keterangan_admin'))
                $table->text('keterangan_admin')->nullable()->after('catatan');
            if (!Schema::hasColumn('pesanans', 'total_harga'))
                $table->unsignedBigInteger('total_harga')->default(0)->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['kode_pesanan','no_resi','ongkir','keterangan_admin','total_harga']);
        });
    }
};
