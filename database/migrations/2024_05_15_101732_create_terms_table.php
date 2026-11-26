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
        // Schema::create('terms', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('parent_id')->nullable();
        //     $table->string('type')->index();
        //     $table->string('name');
        //     $table->string('slug')->nullable();
        //     $table->string('color', 10)->nullable();
        //     $table->integer('display_order')->nullable();
        //     $table->timestamps();

        //     $table->foreign('parent_id')->references('id')->on('terms')->nullOnDelete();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
