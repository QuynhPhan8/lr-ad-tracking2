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

            $table->foreignId('dai_ly_id')
                ->nullable()
                ->after('nguoi_gui_id');

            $table->unsignedBigInteger('nguoi_gui_id')
                ->nullable()
                ->change();

            $table->foreign('dai_ly_id')->references('id')->on('dai_ly_user')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('don_hangs', function (Blueprint $table) {

            $table->dropColumn('dai_ly_id');

            $table->unsignedBigInteger('nguoi_gui_id')
                ->nullable(false)
                ->change();
        });
    }
};
