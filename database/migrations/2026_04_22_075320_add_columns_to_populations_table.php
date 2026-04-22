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
        Schema::table('populations', function (Blueprint $table) {
            $table->decimal('luas', 10, 2)->nullable()->comment('Luas wilayah (km2)');
            $table->decimal('kepadatan', 10, 2)->nullable()->comment('Kepadatan penduduk per km2');
            $table->integer('jumlah_usia')->nullable()->comment('Jumlah usia/kelompok usia');
            $table->integer('jumlah_rt')->nullable()->comment('Jumlah RT (Rukun Tetangga)');
            $table->integer('jumlah_rw')->nullable()->comment('Jumlah RW (Rukun Warga)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('populations', function (Blueprint $table) {
            $table->dropColumn(['luas', 'kepadatan', 'jumlah_usia', 'jumlah_rt', 'jumlah_rw']);
        });
    }
};
