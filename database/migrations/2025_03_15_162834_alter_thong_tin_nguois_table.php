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
        Schema::table('thong_tin_nguois', function (Blueprint $table) {
            $table->boolean('nguoi_nhan')->nullable()->after('loai_khach_hang');
            $table->boolean('nguoi_gui')->nullable()->after('loai_khach_hang');
        });
        

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
