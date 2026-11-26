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
            $table->bigInteger('don_gia')->nullable()->after('chargeable_weight');
        });

        Schema::table('goi_hangs', function (Blueprint $table) {
            $table->decimal('convert_weight', 10, 2)->nullable()->after('weight');
        });

        Schema::table('dich_vus', function (Blueprint $table) {
            $table->unsignedBigInteger('gia_tri_tinh')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
