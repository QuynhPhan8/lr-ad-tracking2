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
        Schema::create('dich_vu_phan_tram', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dich_vu_id')->constrained('dich_vus')->cascadeOnDelete();
            $table->string('loai')->default('can_nang');
            $table->decimal('min', 10, 2)->nullable();
            $table->decimal('max', 10, 2)->nullable();
            $table->string('ma_dieu_kien')->nullable();
            $table->decimal('phan_tram', 5, 2)->default(0);
            $table->timestamps();

            $table->index(['dich_vu_id', 'loai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        
    }
};
