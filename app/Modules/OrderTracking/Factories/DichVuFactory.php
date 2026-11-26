<?php

namespace App\Modules\OrderTracking\Factories;

use App\Modules\OrderTracking\Models\DichVu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\ordertracking\Models\DichVu>
 */
class DichVuFactory extends Factory
{
    protected $model = DichVu::class;

    public function definition(): array
    {
        return [
            'ten'=>strtoupper(fake()->lexify('???')),
            'chi_nhanh'=>'HCM',
        ];
    }
}
