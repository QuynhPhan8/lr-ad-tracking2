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
        Schema::create('don_hangs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('ngay_tao');
            $table->string('ten_mat_hang');
            $table->string('ghi_chu')->nullable();
            $table->string('so_van_don_noi_bo');
            $table->string('so_van_don_chuyen_tiep')->nullable();
            $table->string('ma_noi_dia')->nullable();
            $table->string('thoi_gian_giao_du_kien')->nullable();
            $table->string('gross_weight')->nullable();
            $table->string('chargeable_weight')->nullable();
            $table->decimal('vat', 10, 1)->nullable();
            $table->integer('cuoc_grab')->nullable();
            $table->integer('cuoc_ban')->nullable();
            $table->integer('cuoc_dai_ly')->nullable();
            $table->integer('phu_thu')->nullable();
            $table->integer('loi_nhuan')->nullable();
            $table->integer('cuoc_den_bu')->nullable();
            $table->integer('tien_thu_thieu')->nullable();
            $table->string('tinh_trang_hien_tai')->nullable();
            $table->boolean('da_thanh_toan_dai_ly')->nullable();
            $table->boolean('da_thanh_toan')->nullable();
            $table->boolean('da_nhan_hang')->nullable();
            $table->boolean('can_xuat_don')->nullable();
            $table->boolean('don_hang_loi')->nullable();
            $table->boolean('don_giam_gia')->nullable();
            

            $table->unsignedBigInteger('nguoi_ban_hang_id')->nullable();
            $table->unsignedBigInteger('nguoi_gui_id')->nullable();
            $table->unsignedBigInteger('nguoi_nhan_id')->nullable();
            $table->unsignedBigInteger('doi_tac_id')->nullable();
            $table->unsignedBigInteger('dich_vu_id')->nullable();
            $table->unsignedBigInteger('dia_diem_den_id')->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->userstamps();

            $table->foreign('doi_tac_id')->references('id')->on('doi_tacs')->onDelete('cascade');
            $table->foreign('dich_vu_id')->references('id')->on('dich_vus')->onDelete('cascade');
            $table->foreign('dia_diem_den_id')->references('id')->on('dia_diems')->onDelete('cascade');
            $table->foreign('nguoi_ban_hang_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
            $table->foreign('nguoi_gui_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
            $table->foreign('nguoi_nhan_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('don_hangs');
    }
};
