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
            $table->date('tgl_sidang_tpp')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_integrasi', function (Blueprint $table) {
            $table->string('tgl_sidang_tpp')->nullable()->change();
        });
    }
};
