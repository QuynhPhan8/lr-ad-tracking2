<?php

namespace Database\Seeders\Auth;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('users');

        //DB::transaction(function () {
            // master administrator, xem trong config site.master_admin_id
            User::factory()->create([
                'id' => 16,
                'username' => 'dev_admin',
                'name' => 'Dev Admin',
                'email' => 'admin@example.test',
            ])->roles()->updateOrCreate(['role' => 'admin']);

            // User::factory()->create([
            //     'username' => 'site_admin',
            //     'name' => 'Site Admin',
            //     'email' => 'admin.site@example.test',
            // ])->roles()->updateOrCreate(['role' => 'admin']);

            // User::factory()->create([
            //     'username' => 'marketing',
            //     'name' => 'Marketing',
            //     'email' => 'marketing@example.test',
            // ])->roles()->updateOrCreate(['role' => 'marketing']);

            // User::factory()->create([
            //     'username' => 'moderator',
            //     'name' => 'Moderator',
            //     'email' => 'moderator@example.test',
            // ])->roles()->updateOrCreate(['role' => 'nhan-vien']);

            //User::factory()->count(10)->create();

            // User::firstWhere('username', 'dev_admin')->assignRole('Quản trị');
            // User::firstWhere('username', 'shop_admin')->assignRole('Quản trị');
            // User::firstWhere('username', 'marketing')->assignRole('Marketing');
            // User::firstWhere('username', 'moderator')->assignRole('Chuyên viên');
        //});

        $this->enableForeignKeys();
    }
}
