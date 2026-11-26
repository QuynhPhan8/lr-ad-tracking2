<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $citiesContent = File::get(database_path('data/tinh_tp.json'));
        $cities = json_decode($citiesContent, true);

        foreach ($cities as &$city) {
            $city['id'] = (int) $city['code'];
        }

        DB::table('cities')->upsert($cities, ['id']);

        $districtsContent = File::get(database_path('data/quan_huyen.json'));
        $districts = json_decode($districtsContent, true);

        foreach ($districts as &$district) {
            $district['id'] = (int) $district['code'];
            $district['city_id'] = (int) $district['parent_code'];
            unset($district['path']);
            unset($district['path_with_type']);
            unset($district['parent_code']);
        }

        DB::table('districts')->upsert($districts, ['id']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
