<?php

namespace Database\Seeders\OrderTracking;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Menu\Models\Menu;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinhTrangDonSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('tinh_trang_dons');

        TinhTrangDon::factory()->create([
            'ten'=>'Label Created ( vừa tạo label)',
            'thu_tu'=>0,
        ]);
        TinhTrangDon::factory()->create([
            'ten'=>'Warehouse (hàng đang tại kho)',
            'thu_tu'=>1,
        ]);
        TinhTrangDon::factory()->create([
            'ten'=>'Storing in container (lên công)',
            'thu_tu'=>2,
        ]);
        TinhTrangDon::factory()->create([
            'ten'=>'At port waiting for vessel (tại cảng chờ tàu)',
            'thu_tu'=>3,
        ]);
        TinhTrangDon::factory()->create([
            'ten'=>' Under way (tàu đang đi)',
            'thu_tu'=>4,
        ]);
        TinhTrangDon::factory()->create([
            'ten'=>'Phippines port (hàng đã cập cảng Phils)',
            'thu_tu'=>5,
        ]);
        TinhTrangDon::factory()->create([
            'ten'=>' On going delivery (đang giao hàng)',
            'thu_tu'=>6,
        ]);

        $this->enableForeignKeys();
    }
}
