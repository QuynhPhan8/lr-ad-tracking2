<?php

namespace App\Modules\OrderTracking\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\OrderTracking\Enums\LoaiKhachHang;
use App\Modules\OrderTracking\Enums\ThongTinNguoiEnums;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\ordertracking\Models\ThongTinNguoi>
 */
class ThongTinNguoiFactory extends Factory
{
    protected $model = ThongTinNguoi::class;

    public function definition(): array
    {    
        $type = $this->faker->randomElement(['admin', 'khachHang']);
        return [
            'type'=> $type,
            'loai_khach_hang'=>$type === 'admin' ? null : fake()->randomElement(['cu', 'moi']),
            'ten' => $this->faker->name,
            'so_dien_thoai' => $this->faker->phoneNumber,
            'dia_chi' => $this->faker->address,
            'quoc_gia' => $this->faker->country, 
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            
        ];
    }
}
