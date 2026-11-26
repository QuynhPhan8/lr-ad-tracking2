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
        Schema::create('chi_phi_hang_muc', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->timestamps();
        });

        Schema::create('chi_phi_phieu', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->timestamp('ngay_tao')->nullable();
            $table->timestamp('ngay_bat_dau')->nullable();
            $table->timestamp('ngay_ket_thuc')->nullable();
            $table->bigInteger('tong_tien')->nullable();
            $table->timestamps();
            $table->userstamps();
        });

        Schema::create('chi_phi_phieu_chi_tiet', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('phieu_chi_phi_id')->nullable();
            $table->unsignedBigInteger('chi_phi_id')->nullable();
            $table->bigInteger('so_tien')->nullable();
            $table->timestamps();

            $table->foreign('phieu_chi_phi_id')->references('id')->on('chi_phi_phieu')->onDelete('cascade');
            $table->foreign('chi_phi_id')->references('id')->on('chi_phi_hang_muc')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_phi_phieu_chi_tiet');
        Schema::dropIfExists('chi_phi_hang_muc');
        Schema::dropIfExists('chi_phi_phieu');
    }
};
