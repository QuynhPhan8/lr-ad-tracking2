<?php

namespace Database\Seeders\Auth;

use App\Modules\Auth\Models\Permission;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use Database\Seeders\Traits\DisableForeignKeys;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleSeeder extends Seeder
{
    use DisableForeignKeys;

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->disableForeignKeys();

        DB::table(config('permission.table_names.model_has_roles'))->truncate();
        DB::table(config('permission.table_names.model_has_permissions'))->truncate();
        DB::table(config('permission.table_names.roles'))->truncate();

        $permissions = Permission::whereNotNull('parent_id')->pluck('id')->all();

        // Create Roles
        $quantri = Role::create([
            'name' => 'Quản trị',
            'guard_name' => 'web',
        ]);

        $quantri->givePermissionTo($permissions);

        Role::create([
            'name' => 'Chuyên viên',
            'guard_name' => 'web',
        ]);

        Role::create([
            'name' => 'Marketing',
            'guard_name' => 'web',
        ]);

        $this->enableForeignKeys();
    }
}
