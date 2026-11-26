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
        Schema::create('bang_luongs', function (Blueprint $table) {
            $table->id();
            $table->string('ten_bang_luong');
            $table->unsignedBigInteger('nhan_vien_id');
            $table->timestamp('ngay_bat_dau')->nullable();
            $table->timestamp('ngay_ket_thuc')->nullable();
            $table->integer('mua_hang_ho')->nullable();
            $table->integer('tam_ung')->nullable();
            $table->integer('luong_can_ban')->nullable();
            $table->integer('bao_hiem')->nullable();
            $table->integer('phu_cap')->nullable();
            $table->integer('thuong_nong')->nullable();
            $table->integer('tang_ca')->nullable();
            $table->integer('tien_thu_thieu')->nullable();
            $table->integer('thuong')->nullable();
            $table->integer('doanh_thu')->nullable();
            $table->integer('doanh_thu_don_giam_gia')->nullable();
            $table->integer('luong_thuc_lanh')->nullable();
            $table->timestamps();

            $table->foreign('nhan_vien_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bang_luongss');
    }
};
