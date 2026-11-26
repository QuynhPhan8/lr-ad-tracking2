<?php

namespace Database\Seeders\OrderTracking;

use App\Modules\OrderTracking\Models\MatHang;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatHangSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('mat_hangs');

        MatHang::factory()->create([
            'ten'=>'Shirt',
        ]);
        MatHang::factory()->create([
            'ten'=>'Bra',
        ]);
        MatHang::factory()->create([
            'ten'=>'Panties',
        ]);
        MatHang::factory()->create([
            'ten'=>'Pants',
        ]);
        MatHang::factory()->create([
            'ten'=>'Fried onion',
        ]);
        MatHang::factory()->create([
            'ten'=>'Tea',
        ]);
        MatHang::factory()->create([
            'ten'=>'Spices',
        ]);
        MatHang::factory()->create([
            'ten'=>'Body cosmetics',
        ]);
        MatHang::factory()->create([
            'ten'=>'Serum',
        ]);

        $this->enableForeignKeys();
    }
}
