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
        Schema::create('dai_ly_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('nguoi_gioi_thieu_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('ten_dai_ly')->nullable();
            $table->string('ten_nguoi_dai_dien')->nullable();
            $table->string('dia_chi')->nullable();
            $table->timestamps();
            $table->userstamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('nguoi_gioi_thieu_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
        });

        Schema::create('dai_ly_don_hang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('don_hang_id')->nullable();
            $table->unsignedBigInteger('nguoi_gui_id')->nullable();
            $table->unsignedBigInteger('nguoi_nhan_id')->nullable();
            $table->unsignedBigInteger('nguoi_ban_id')->nullable();
            $table->timestamps();
            $table->userstamps();

            $table->foreign('nguoi_gui_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('don_hang_id')->references('id')->on('don_hangs')->onDelete('cascade');
            $table->foreign('nguoi_nhan_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
            $table->foreign('nguoi_ban_id')->references('id')->on('thong_tin_nguois')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dai_ly_user');
        Schema::dropIfExists('dai_ly_don_hang');
    }
};
