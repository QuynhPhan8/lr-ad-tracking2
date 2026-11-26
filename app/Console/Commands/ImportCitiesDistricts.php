<?php

namespace App\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ImportCitiesDistricts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-cities-districts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //Data from https://github.com/madnh/hanhchinhvn/

        $citiesContent = File::get(storage_path('app/data/tinh_tp.json'));
        $cities = json_decode($citiesContent, true);

        foreach ($cities as &$city) {
            $city['id'] = (int) $city['code'];
        }

        DB::table('cities')->upsert($cities, ['id']);

        $districtsContent = File::get(storage_path('app/data/quan_huyen.json'));
        $districts = json_decode($districtsContent, true);

        foreach ($districts as &$district) {
            $district['id'] = (int) $district['code'];
            $district['city_id'] = (int) $district['parent_code'];
            unset($district['path']);
            unset($district['path_with_type']);
            unset($district['parent_code']);
        }

        DB::table('districts')->upsert($districts, ['id']);

        $this->info('Done');
    }
}
