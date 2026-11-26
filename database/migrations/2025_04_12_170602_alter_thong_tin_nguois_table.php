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
        Schema::table('thong_tin_nguois', function (Blueprint $table) {
            $table->unsignedBigInteger('dia_diem_id')->nullable()->after('quoc_gia');

            $table->foreign('dia_diem_id')->references('id')->on('dia_diems')->onDelete('cascade');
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
