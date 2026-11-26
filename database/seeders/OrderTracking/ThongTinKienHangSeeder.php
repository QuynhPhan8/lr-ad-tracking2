<?php
namespace Database\Seeders\OrderTracking;

use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\KichThuocBox;
use App\Modules\OrderTracking\Models\LichSuDonHang;
use App\Modules\OrderTracking\Models\MatHang;
use App\Modules\OrderTracking\Models\ThongTinKienHang;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThongTinKienHangSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('thong_tin_kien_hangs');

        $donHangs = DonHang::all();

        foreach($donHangs as $donHang){
            $matHangIds = MatHang::pluck('id')->toArray();
            // Giả định mỗi đơn hàng có từ 1 đến 5 lịch sử tình trạng
            $matHangsIdsRandom = collect($matHangIds)->random(rand(1, 5));

            foreach ($matHangsIdsRandom as $matHangId) {
                ThongTinKienHang::factory()->create([
                    'don_hang_id' => $donHang->id,
                    'mat_hang_id' => $matHangId,
                ]);
            }
        }

        $this->enableForeignKeys();
    }
}
