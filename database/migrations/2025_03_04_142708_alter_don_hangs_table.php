<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('don_hangs', function (Blueprint $table) {
            $table->boolean('don_gioi_thieu')->nullable()->after('don_giam_gia');
        });
        Schema::table('bang_luongs', function (Blueprint $table) {
            $table->boolean('phan_tram_thuong')->nullable()->after('thuong_don_giam_gia');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
