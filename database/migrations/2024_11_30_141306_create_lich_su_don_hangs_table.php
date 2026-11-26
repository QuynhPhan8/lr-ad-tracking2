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
        Schema::create('lich_su_don_hangs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('thoi_gian_van_chuyen');
            $table->unsignedBigInteger('don_hang_id')->nullable();
            $table->unsignedBigInteger('tinh_trang_id')->nullable();
            $table->string('local')->nullable(); 
            $table->longText('ghi_chu')->nullable(); 
           
            $table->foreign('don_hang_id')->references('id')->on('don_hangs')->onDelete('cascade');
            $table->foreign('tinh_trang_id')->references('id')->on('tinh_trang_dons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_su_don_hangs');
    }
};
