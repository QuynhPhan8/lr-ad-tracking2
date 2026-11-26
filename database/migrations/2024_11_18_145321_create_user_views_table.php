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
        Schema::create('user_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('table_name');
            $table->string('view_name')->nullable();
            $table->string('view_title')->nullable();
            $table->json('filters')->nullable();
            $table->string('sort')->nullable();
            $table->json('hidden_columns')->nullable();
            $table->integer('order')->nullable();

            $table->unique(['user_id', 'table_name', 'view_name']);
            $table->index(['user_id', 'table_name']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_views');
    }
};
