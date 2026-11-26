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
        // Schema::create('posts', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('title');
        //     $table->string('slug');
        //     $table->foreignId('category_id')->nullable()->constrained('terms')->nullOnDelete();
        //     $table->text('excerpt')->nullable();
        //     $table->longText('content')->nullable();
        //     $table->string('image')->nullable();
        //     $table->string('post_status');
        //     $table->timestamp('published_at')->nullable();
        //     $table->timestamps();
        //     $table->softDeletes();
        //     $table->userstamps();
        // });
        // Schema::create('post_term', function (Blueprint $table) {
        //     $table->unsignedBigInteger('post_id');
        //     $table->unsignedBigInteger('term_id');
        //     $table->foreign('post_id')->references('id')->on('posts')->cascadeOnDelete();
        //     $table->foreign('term_id')->references('id')->on('terms')->cascadeOnDelete();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('post_term');
        // Schema::dropIfExists('posts');
    }
};
