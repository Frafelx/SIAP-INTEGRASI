<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('layanan_integrasi', function (Blueprint $table) {
            // Kolom histori informasi yang benar sesuai permintaan
            $table->timestamp('histori_pengingat_validasi_vcall')->nullable();
            $table->timestamp('histori_info_jadwal_sidang')->nullable();
            $table->timestamp('histori_pengingat_jadwal_sidang')->nullable();
            $table->timestamp('histori_info_hasil_sidang')->nullable();
            $table->timestamp('histori_pengingat_hasil_sidang')->nullable();
            $table->timestamp('histori_info_pembayaran')->nullable();
            $table->timestamp('histori_pengingat_pembayaran')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_integrasi', function (Blueprint $table) {
            $table->dropColumn([
                'histori_pengingat_validasi_vcall',
                'histori_info_jadwal_sidang',
                'histori_pengingat_jadwal_sidang',
                'histori_info_hasil_sidang',
                'histori_pengingat_hasil_sidang',
                'histori_info_pembayaran',
                'histori_pengingat_pembayaran'
            ]);
        });
    }
};
