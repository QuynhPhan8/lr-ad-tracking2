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
            $table->dropColumn('thuong_nong');
            $table->renameColumn('mua_hang_ho','ngay_cong_chuan')->nullable();
            $table->renameColumn('bao_hiem','ngay_di_lam')->nullable();
            $table->integer('ngay_nghi_phep')->nullable();
            $table->integer('ngay_khong_tinh_luong')->nullable();
            $table->integer('tong_ngay_tinh_luong')->nullable();
            $table->integer('phu_cap_xang_xe')->nullable();
            $table->integer('phu_cap_dien_thoai')->nullable();
            $table->integer('trach_nhiem')->nullable();
            $table->integer('bhxh')->nullable();
            $table->integer('bhyt')->nullable();
            $table->integer('bhtn')->nullable();
            $table->integer('thue_tncn')->nullable();
            $table->string('ghi_chu')->nullable();
            $table->integer('muc_luong')->nullable();
            $table->integer('tong_thu_nhap')->nullable();
            $table->integer('tong_khau_tru')->nullable();
            $table->integer('tong_thuong')->nullable();
            $table->string('chuc_vu')->nullable();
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
