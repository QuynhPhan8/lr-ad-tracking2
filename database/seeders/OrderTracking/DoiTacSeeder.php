<?php

namespace Database\Seeders\OrderTracking;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Menu\Models\Menu;
use App\Modules\OrderTracking\Models\DoiTac;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoiTacSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('doi_tacs');

        DoiTac::factory()->create([
            'ten'=>'ANS',
            'thu_tu'=>1,
        ]);
        DoiTac::factory()->create([
            'ten'=>'SAIKO',
            'thu_tu'=>2,
        ]);
        DoiTac::factory()->create([
            'ten'=>'ALPHA',
            'thu_tu'=>3,
        ]);
        $this->enableForeignKeys();
    }
}
