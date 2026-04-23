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
            $table->string('dokumen_sk')->nullable()->after('tanggal_sk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_integrasi', function (Blueprint $table) {
            $table->dropColumn('dokumen_sk');
        });
    }
};
