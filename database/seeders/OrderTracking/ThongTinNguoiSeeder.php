<?php

namespace Database\Seeders\OrderTracking;

use App\Modules\OrderTracking\Models\MatHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThongTinNguoiSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('thong_tin_nguois');

        ThongTinNguoi::factory()->count(20)->create();

        $this->enableForeignKeys();
    }
    
}
