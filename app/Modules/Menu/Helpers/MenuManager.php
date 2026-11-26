<?php
namespace App\Modules\Menu\Helpers;

use App\Modules\Menu\Models\Menu;
use App\Modules\Menu\Models\MenuItem;
use App\Modules\Menu\Models\ViewMenuItem;

class MenuManager
{
    public function get($position)
    {
        if (blank($position)) {
            return [];
        }

        $menu = Menu::where('position', $position)->first();

        if (!$menu) {
            return [];
        }

        $list = $menu->menuItems()
            ->orderBy('order', 'asc')
            ->get();

        $root = $list->where('parent_id', null);
        $tree = collect([]);
        foreach ($root as $item) {
            $tree->push($this->buildMenuItemTree($item, $list));
        }

        return $tree;
    }

    private function buildMenuItemTree(MenuItem $item, $list, $level = 0)
    {
        $menuItem = ViewMenuItem::fromModel($item);

        $children = $list->where('parent_id', $item->id);
        if ($children->count() > 0) {
            foreach ($children as $child) {
                $menuItem->children[] = $this->buildMenuItemTree($child, $list, $level + 1);
            }
        }

        return $menuItem;
    }
}