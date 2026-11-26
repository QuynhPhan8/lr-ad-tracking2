<?php

namespace App\Modules\Menu\Services;

use App\Modules\Menu\Models\Menu;
use Illuminate\Http\Request;

class MenuQuery
{
    public function getMenuPositionsAsOptions()
    {
        $menu_positions = config('site.menu_positions');
        $menu_position_options = [];
        foreach ($menu_positions as $position => $label) {
            $menu_position_options[] = [
                'value' => $position,
                'label' => $label,
            ];
        }

        return $menu_position_options;
    }

    public function getList(Request $request)
    {
        $query = Menu::query();
        return $query->get();
    }

    public function find($id)
    {
        return Menu::find($id);
    }
}