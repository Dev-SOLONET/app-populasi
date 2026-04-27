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
            $table->decimal('luas', 10, 2)->nullable()->after('population');
            $table->decimal('kepadatan', 10, 2)->nullable()->after('luas');
            $table->unsignedBigInteger('jumlah_usia')->nullable()->after('kepadatan');
            $table->unsignedBigInteger('jumlah_rt')->nullable()->after('jumlah_usia');
            $table->unsignedBigInteger('jumlah_rw')->nullable()->after('jumlah_rt');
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
