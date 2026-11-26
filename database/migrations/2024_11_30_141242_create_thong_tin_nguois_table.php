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
        Schema::create('thong_tin_nguois', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('loai_khach_hang')->nullable();
            $table->string('ten');
            $table->string('so_dien_thoai')->nullable();
            $table->string('dia_chi')->nullable();
            $table->string('state')->nullable();
            $table->string('post_code')->nullable();
            $table->string('quoc_gia')->nullable();
            $table->boolean('da_thanh_toan')->nullable();
            $table->boolean('da_nhan_hang')->nullable();
            $table->timestamps();
            $table->userstamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thong_tin_nguois');
    }
};
