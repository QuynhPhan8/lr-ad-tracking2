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
        Schema::table('bang_luongs', function (Blueprint $table) {
            $table->integer('doanh_thu_gioi_thieu')->nullable()->after('doanh_thu_don_loi');
            $table->integer('thuong_gioi_thieu')->nullable()->after('thuong_don_giam_gia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
