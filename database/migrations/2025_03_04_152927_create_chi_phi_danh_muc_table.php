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
        Schema::create('chi_phi_danh_muc', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->timestamps();
        });

        Schema::table('chi_phi_phieu', function (Blueprint $table) {
            $table->unsignedBigInteger('danh_muc_chi_phi_id')->nullable();

            $table->foreign('danh_muc_chi_phi_id')->references('id')->on('chi_phi_danh_muc')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_phi_danh_muc');
    }
};
