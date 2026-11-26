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
        Schema::create('khach_hang_tu_van', function (Blueprint $table) {
            $table->id();
            $table->timestamp('ngay_tiep_nhan');
            $table->string('ten');
            $table->string('so_dien_thoai')->nullable();
            $table->string('nguon_lien_lac')->nullable();
            $table->string('dia_chi')->nullable();
            $table->string('phuong_thuc_van_chuyen')->nullable();
            $table->string('tinh_trang')->nullable();
            $table->longText('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khach_hang_lien_he');
    }
};
