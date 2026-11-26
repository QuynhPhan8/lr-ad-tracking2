<?php
namespace Database\Seeders\OrderTracking;

use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\KichThuocBox;
use App\Modules\OrderTracking\Models\LichSuDonHang;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LSDonHangSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('lich_su_don_hangs');

        DonHang::factory()->count(15)->create()->each(function ($donHang) {
            $tinhTrangIds = TinhTrangDon::pluck('id')->toArray();
            // Giả định mỗi đơn hàng có từ 1 đến 5 lịch sử tình trạng
            $tinhTrangIdsRandom = collect($tinhTrangIds)->random(rand(1, 5));

            foreach ($tinhTrangIdsRandom as $tinhTrangId) {
                LichSuDonHang::factory()->create([
                    'don_hang_id' => $donHang->id,
                    'tinh_trang_id' => $tinhTrangId,
                    'thoi_gian_van_chuyen' => now()->subDays(rand(1, 365)), // Giả định thời gian trong khoảng một năm trước
                ]);
            }
            $tinh_trang_now = $donHang->tinhTrangHienTai()->ten;
            $donHang->tinh_trang_hien_tai = $tinh_trang_now;
            $donHang->save();
        });

        $this->enableForeignKeys();
    }
}
