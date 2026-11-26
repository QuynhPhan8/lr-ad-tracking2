<?php

namespace App\Modules\Menu\Services;

use App\Modules\Menu\Models\Menu;
use App\Modules\Menu\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemQuery
{
    public function getList(Menu $menu)
    {
        $list = MenuItem::query()
            ->ofMenu($menu)
            ->orderBy('order', 'asc')
            ->get();

        $root = $list->where('parent_id', null);
        $tree = [];
        foreach ($root as $item) {
            $tree[] = $this->buildMenuItemTree($item, $list);
        }

        return $tree;
    }

    public function find($id)
    {
        return MenuItem::find($id);
    }

    private function buildMenuItemTree(MenuItem $item, $list, $level = 0)
    {
        if ($item->type == 'custom') {
            $url = $item->link;
        } else {
            $typeClass = config('site.menu_types.'. $item->type);
            $url = class_exists($typeClass) ? $typeClass::getUrl($item->link) : $item->link;
        }

        $menuItem = [
            'id' => $item->id,
            'title' => $item->title,
            'type' => $item->type,
            'link' => $item->link,
            'level' => $level,
            'parent_id' => $item->parent_id,
            'target_blank' => $item->target_blank,
            'css_class' => $item->css_class,
            'order' => $item->order,
            'url' => $url,
            'children' => [],
        ];

        $children = $list->where('parent_id', $item->id);
        if ($children->count() > 0) {
            foreach ($children as $child) {
                $menuItem['children'][] = $this->buildMenuItemTree($child, $list, $level + 1);
            }
        }

        return $menuItem;
    }
}