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
        Schema::create('thong_tin_kien_hangs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('don_hang_id')->nullable();
            $table->unsignedBigInteger('mat_hang_id')->nullable();
            $table->integer('so_luong')->nullable();
            $table->unsignedBigInteger('dia_diem_id')->nullable();
            $table->string('don_vi')->nullable();
            $table->decimal('don_gia',10,3)->nullable();
            $table->string('tong_cong')->nullable();
            $table->string('ghi_chu')->nullable();
            $table->timestamps();

            $table->foreign('don_hang_id')->references('id')->on('don_hangs')->onDelete('cascade');
            $table->foreign('mat_hang_id')->references('id')->on('mat_hangs')->onDelete('cascade');
            $table->foreign('dia_diem_id')->references('id')->on('dia_diems')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thong_tin_kien_hangs');
    }
};
