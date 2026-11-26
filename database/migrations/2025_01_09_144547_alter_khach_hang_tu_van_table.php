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
        Schema::create('quoc_gia', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('thu_tu');
            $table->timestamps();
        });

        Schema::table('khach_hang_tu_van', function (Blueprint $table) {
            $table->unsignedBigInteger('quoc_gia_id')->nullable()->after('tinh_trang');

            $table->foreign('quoc_gia_id')->references('id')->on('quoc_gia');
        });

        

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
