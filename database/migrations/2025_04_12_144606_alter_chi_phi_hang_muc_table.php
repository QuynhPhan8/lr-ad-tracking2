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
        Schema::table('chi_phi_hang_muc', function (Blueprint $table) {
            $table->unsignedBigInteger('danh_muc_id')->nullable()->after('ten');

            $table->foreign('danh_muc_id')->references('id')->on('chi_phi_danh_muc')->onDelete('cascade');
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
