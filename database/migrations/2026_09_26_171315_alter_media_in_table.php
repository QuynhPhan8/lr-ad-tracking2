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
        Schema::table('don_hangs', function (Blueprint $table) {
            $table->json('sender_photos')->nullable();
            $table->json('vat_photos')->nullable();
            $table->json('document_photos')->nullable();
        });

        Schema::table('goi_hangs', function (Blueprint $table) {
            $table->json('photos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('don_hangs', function (Blueprint $table) {
            $table->dropColumn([
                'sender_photos',
                'vat_photos',
                'document_photos',
            ]);
        });

        Schema::table('goi_hangs', function (Blueprint $table) {
            $table->dropColumn('photos');
        });
    }
};
