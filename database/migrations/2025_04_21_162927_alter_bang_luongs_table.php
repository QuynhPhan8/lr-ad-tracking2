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
            $table->integer('so_don_gioi_thieu')->nullable()->after('so_don_loi');
            $table->decimal('tong_ngay_tinh_luong',10,1)->change();
            $table->decimal('ngay_di_lam',10,1)->change();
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
