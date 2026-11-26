<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\HocVien\Models\HocVien;
use App\Modules\Lop\Models\Lop;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('settings');

        $settingData = [
            'site_name' => 'Laravel Starter',
            'site_logo' => '/assets/img/logo.png',
            'site_logo_mobile' => '/assets/img/logo-mobile.png',
            'site_icon' => '/assets/img/favicon.png',
        ];

        settings()->setMany($settingData);

        $this->enableForeignKeys();
    }
}
