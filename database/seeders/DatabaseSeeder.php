<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Modules\Products\Models\ProductCategory;
use App\Modules\Products\Services\ProductCategoryService;
use Database\Seeders\Auth\PermissionRoleSeeder;
use Database\Seeders\Auth\UserSeeder;
use Database\Seeders\Cms\CategorySeeder;
use Database\Seeders\Cms\PostSeeder;
use Database\Seeders\Menu\MenuSeeder;
use Database\Seeders\OrderTracking\DiaDiemSeeder;
use Database\Seeders\OrderTracking\DichVuSeeder;
use Database\Seeders\OrderTracking\DoiTacSeeder;
use Database\Seeders\OrderTracking\LSDonHangSeeder;
use Database\Seeders\OrderTracking\MatHangSeeder;
use Database\Seeders\OrderTracking\ThongTinKienHangSeeder;
use Database\Seeders\OrderTracking\ThongTinNguoiSeeder;
use Database\Seeders\OrderTracking\TinhTrangDonSeeder;
use Database\Seeders\Products\ProductCategorySeeder;
use Database\Seeders\SettingSeeder as SeedersSettingSeeder;
use Database\Seeders\Yoga\BaiHocSeeder;
use Database\Seeders\Yoga\BaiHocViewSeeder;
use Database\Seeders\Yoga\GiaoVienSeeder;
use Database\Seeders\Yoga\HocVienSeeder;
use Database\Seeders\Yoga\LopSeeder;
use Database\Seeders\Yoga\SettingSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    //     $this->call(UserSeeder::class);

    //    $this->call(SeedersSettingSeeder::class);

        // $this->call(TinhTrangDonSeeder::class);
        //$this->call(DiaDiemSeeder::class);
        // $this->call(ThongTinNguoiSeeder::class);
        // $this->call(MatHangSeeder::class);
        // $this->call(DoiTacSeeder::class);
        // $this->call(DichVuSeeder::class);
        $this->call(LSDonHangSeeder::class);
        // $this->call(ThongTinKienHangSeeder::class);
    }
}
