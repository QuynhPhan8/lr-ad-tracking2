<?php

namespace Database\Seeders\OrderTracking;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Menu\Models\Menu;
use App\Modules\OrderTracking\Models\DichVu;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DichVuSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('dich_vus');

        DichVu::factory()->create([
            'ten'=>'SEA',
            'chi_nhanh'=>'HCM',
        ]);
        DichVu::factory()->create([
            'ten'=>'AIR',
            'chi_nhanh'=>'HCM',
        ]);
        $this->enableForeignKeys();
    }
}
