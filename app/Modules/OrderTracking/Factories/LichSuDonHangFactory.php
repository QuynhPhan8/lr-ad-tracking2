<?php

namespace App\Modules\OrderTracking\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\LichSuDonHang;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\OrderTracking\Models\LichSuDonHang>
 */
class LichSuDonHangFactory extends Factory
{
    protected $model = LichSuDonHang::class;

    public function definition(): array
    {
        return [
            'don_hang_id' => DonHang::factory(),
            'tinh_trang_id' => TinhTrangDon::factory(),
        ];
    }
}
