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
        Schema::create('goi_hangs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('don_hang_id')->nullable();
            $table->integer('so_kien')->nullable();;
            $table->string('type')->nullable();;
            $table->string('length')->nullable();;
            $table->string('width')->nullable();;
            $table->string('height')->nullable();;
            $table->string('weight')->nullable();;
            $table->timestamps();

            $table->foreign('don_hang_id')->references('id')->on('don_hangs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goi_hangs');
    }
};
