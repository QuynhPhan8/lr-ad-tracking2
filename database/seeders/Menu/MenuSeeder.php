<?php

namespace Database\Seeders\Menu;

use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Menu\Models\Menu;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('menu_items');
        $this->truncate('menus');

        $menu = Menu::factory()->create([
            'id' => 1,
            'name' => 'Menu',
        ]);

        $menu->menuItems()->createMany([
            [
                'id' => 1,
                'parent_id' => null,
                'title' => 'Menu 1',
                'type' => 'custom',
                'link' => '/',
                'order' => 1,
            ],
            [
                'id' => 2,
                'parent_id' => null,
                'title' => 'Menu 2',
                'type' => 'custom',
                'link' => '/menu-2',
                'order' => 1,
            ],
            [
                'id' => 3,
                'parent_id' => null,
                'title' => 'Menu 3',
                'type' => 'custom',
                'link' => '/menu-3',
                'order' => 1,
            ],
            [
                'parent_id' => 1,
                'title' => 'Menu 1 - 1',
                'type' => 'custom',
                'link' => '/menu-1-1',
                'order' => 1,
            ],
            [
                'parent_id' => 1,
                'title' => 'Menu 1 - 2',
                'type' => 'custom',
                'link' => '/menu-1-2',
                'order' => 1,
            ],
            [
                'parent_id' => 1,
                'title' => 'Menu 1 - 3',
                'type' => 'custom',
                'link' => '/menu-1-3',
                'order' => 1,
            ],
            [
                'parent_id' => 2,
                'title' => 'Menu 2 - 1',
                'type' => 'custom',
                'link' => '/menu-2-1',
                'order' => 1,
            ],
            [
                'parent_id' => 2,
                'title' => 'Menu 2 - 2',
                'type' => 'custom',
                'link' => '/menu-2-2',
                'order' => 1,
            ],
            [
                'parent_id' => 2,
                'title' => 'Menu 2 - 3',
                'type' => 'custom',
                'link' => '/menu-2-3',
                'order' => 1,
            ],
            [
                'parent_id' => 3,
                'title' => 'Menu 3 - 1',
                'type' => 'custom',
                'link' => '/menu-3-1',
                'order' => 1,
            ],
            [
                'parent_id' => 3,
                'title' => 'Menu 3 - 2',
                'type' => 'custom',
                'link' => '/menu-3-2',
                'order' => 1,
            ],
            [
                'parent_id' => 3,
                'title' => 'Menu 3 - 3',
                'type' => 'custom',
                'link' => '/menu-3-3',
                'order' => 1,
            ],
        ]);


        $this->enableForeignKeys();
    }
}
