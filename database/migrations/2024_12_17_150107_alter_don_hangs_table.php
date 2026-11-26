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
            $table->decimal('gross_weight')->change()->nullable();
            $table->decimal('chargeable_weight')->change()->nullable();
            $table->decimal('hoa_hong',10,1)->after('chargeable_weight')->nullable();
            $table->decimal('thuong_hoa_hong')->after('hoa_hong')->nullable();

            $table->unsignedBigInteger('cuoc_grab')->nullable()->change();
            $table->unsignedBigInteger('cuoc_ban')->nullable()->change();
            $table->unsignedBigInteger('cuoc_dai_ly')->nullable()->change();
            $table->unsignedBigInteger('phu_thu')->nullable()->change();
            $table->unsignedBigInteger('cuoc_den_bu')->nullable()->change();
            $table->unsignedBigInteger('tien_thu_thieu')->nullable()->change();
        });

        Schema::table('goi_hangs', function (Blueprint $table) {
            $table->decimal('length',10,2)->nullable()->change();
            $table->decimal('width',10,2)->nullable()->change();
            $table->decimal('height',10,2)->nullable()->change();
            $table->decimal('weight',10,2)->nullable()->change();
        });

        Schema::table('thong_tin_kien_hangs', function (Blueprint $table) {
            $table->decimal('tong_cong',10,3)->nullable()->change();
        });

        Schema::table('bang_luongs', function (Blueprint $table) {
            $table->dropColumn('thuong');
            $table->unsignedBigInteger('doanh_thu_don_loi')->nullable()->after('doanh_thu_don_giam_gia');
            $table->integer('so_don_thuong')->nullable();
            $table->integer('so_don_giam')->nullable();
            $table->integer('so_don_loi')->nullable();
            $table->integer('chuyen_can')->nullable()->after('luong_can_ban');
            $table->unsignedBigInteger('doanh_thu')->change()->nullable();
            $table->unsignedBigInteger('doanh_thu_don_giam_gia')->change()->nullable();
            $table->unsignedBigInteger('luong_thuc_lanh')->change()->nullable();
            $table->unsignedBigInteger('thuong_don_thuong');
            $table->unsignedBigInteger('thuong_don_giam_gia');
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
