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
            // Kolom histori informasi
            $table->timestamp('histori_info_persyaratan_awal')->nullable();
            $table->timestamp('histori_pengingat_persyaratan_awal')->nullable();
            $table->timestamp('histori_validasi_vcall')->nullable();
            $table->timestamp('histori_info_persyaratan_awal_diterima')->nullable();
            $table->timestamp('histori_info_pernyataan_penjamin')->nullable();
            $table->timestamp('histori_pengingat_pernyataan_penjamin')->nullable();
            $table->timestamp('histori_info_pernyataan_penjamin_diterima')->nullable();
            $table->timestamp('histori_info_litmas_diterima')->nullable();
            $table->timestamp('histori_info_sidang_tpp')->nullable();
            $table->timestamp('histori_info_turun_sk')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_integrasi', function (Blueprint $table) {
            $table->dropColumn([
                'histori_info_persyaratan_awal',
                'histori_pengingat_persyaratan_awal',
                'histori_validasi_vcall',
                'histori_info_persyaratan_awal_diterima',
                'histori_info_pernyataan_penjamin',
                'histori_pengingat_pernyataan_penjamin',
                'histori_info_pernyataan_penjamin_diterima',
                'histori_info_litmas_diterima',
                'histori_info_sidang_tpp',
                'histori_info_turun_sk'
            ]);
        });
    }
};
