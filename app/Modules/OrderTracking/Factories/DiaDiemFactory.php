<?php

namespace App\Modules\OrderTracking\Factories;

use App\Modules\OrderTracking\Models\DiaDiem;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\OrderTracking\Models\DiaDiem>
 */
class DiaDiemFactory extends Factory
{
    protected $model = DiaDiem::class;

    public function definition(): array
    {
        return [
        ];
    }
}
