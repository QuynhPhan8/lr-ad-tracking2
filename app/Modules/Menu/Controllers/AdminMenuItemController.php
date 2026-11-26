<?php

namespace App\Modules\Menu\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Menu\Models\Menu;
use App\Modules\Menu\Services\MenuItemCommand;
use App\Modules\Menu\Services\MenuItemQuery;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminMenuItemController extends Controller
{
    public function __construct(
        public MenuItemQuery $menuItemQuery,
        public MenuItemCommand $menuItemCommand,
    ) { }

    public function index(Menu $menu)
    {
        $list = $this->menuItemQuery->getList($menu);
        return Inertia::render('Admin/Menu/MenuItems', [
            'list' => $list,
            'menu' => $menu,
            'menuTypes' => $this->getMenuTypes(),
        ]);
    }

    public function store(Request $request, Menu $menu)
    {
        $this->menuItemCommand->store($menu, $request->all());
        return redirect()->back()->flashUpdateSuccess(__('Mục menu'));
    }

    private function getMenuTypes()
    {
        $types = collect(config('site.menu_types'));

        return $types->map(function ($class, $key) {
            return [
                'value' => $key,
                'label' => $class::getName(),
                'hasList' => $class::hasList(),
                'list' => $class::hasList() ? $class::getList() : [],
            ];
        });
    }
}