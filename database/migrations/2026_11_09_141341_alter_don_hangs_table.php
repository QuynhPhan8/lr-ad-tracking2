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
        Schema::table('don_hangs', function (Blueprint $table) {
            $table->integer('loi_nhuan_gop_tong')
                ->nullable()
                ->after('loi_nhuan');

            $table->decimal('ty_suat_loi_nhuan', 8, 2)
                ->nullable()
                ->after('loi_nhuan_gop_tong');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('don_hangs', function (Blueprint $table) {
            $table->dropColumn([
                'ty_suat_loi_nhuan',
                'loi_nhuan_gop_tong',
            ]);
        });
    }
};
