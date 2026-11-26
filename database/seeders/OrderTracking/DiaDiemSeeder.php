<?php

namespace Database\Seeders\OrderTracking;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Menu\Models\Menu;
use App\Modules\OrderTracking\Models\DiaDiem;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('dia_diems');

        DiaDiem::factory()->create([
            'ten'=>'Việt Nam',
            'thu_tu'=>1,
        ]);
        DiaDiem::factory()->create([
            'ten'=>'Philippines',
            'thu_tu'=>2,
        ]);
        DiaDiem::factory()->create([
            'ten'=>'Singapore',
            'thu_tu'=>3,
        ]);
        DiaDiem::factory()->create([
            'ten'=>'Mỹ',
            'thu_tu'=>4,
        ]);
        DiaDiem::factory()->create([
            'ten'=>'Australia',
            'thu_tu'=>5,
        ]);
        DiaDiem::factory()->create([
            'ten'=>'Nhật Bản',
            'thu_tu'=>6,
        ]);
        DiaDiem::factory()->create([
            'ten'=>'Hàn Quốc',
            'thu_tu'=>6,
        ]);

        $this->enableForeignKeys();
    }
}
