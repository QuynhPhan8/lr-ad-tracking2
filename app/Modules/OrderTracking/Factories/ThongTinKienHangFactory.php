<?php

namespace App\Modules\OrderTracking\Factories;

use App\Modules\OrderTracking\Enums\UnitGood;
use App\Modules\OrderTracking\Models\ThongTinKienHang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\ordertracking\Models\thongtinkienhang>
 */
class ThongTinKienHangFactory extends Factory
{
    protected $model = ThongTinKienHang::class;

    public function definition(): array
    {
        $so_luong = $this->faker->numberBetween(1, 10);
        $don_gia = $this->faker->numberBetween(1, 10);
        $tong_cong = $so_luong * $don_gia;
        return [
            'don_hang_id' => $this->faker->randomDigitNotNull,
            'mat_hang_id' => $this->faker->randomDigitNotNull,
            'so_luong'=>$so_luong,
            'don_vi'=>UnitGood::pcs,
            'don_gia'=>$don_gia,
            'tong_cong'=> $tong_cong,
            'ghi_chu' => $this->faker->sentence,
        ];
    }
}
