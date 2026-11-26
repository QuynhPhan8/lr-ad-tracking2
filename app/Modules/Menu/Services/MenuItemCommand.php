<?php

namespace App\Modules\Menu\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Menu\Models\Menu;
use App\Modules\Menu\Models\MenuItem;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MenuItemCommand
{
    public function store(Menu $menu, $data)
    {
        if (blank($data)) {
            return null;
        }

        $items = $data['items'] ?? [];

        DB::beginTransaction();

        try {
            //delete all items
            $menu->menuItems()->delete();

            //insert new items
            foreach ($items as $key => $item) {
                $newItem = MenuItem::create([
                    'parent_id' => null,
                    'menu_id' => $menu->id,
                    'title' => $item['title'],
                    'link' => $item['link'],
                    'type' => $item['type'],
                    'order' => $key,
                    'target_blank' => $item['target_blank'] ?? null,
                    'css_class' => $item['css_class'] ?? null,
                    'link_disabled' => $item['link_disabled'] ?? null,
                ]);

                if (count($item['children']) > 0) {
                    $this->createSubMenu($newItem, $item['children']);
                }
            }

            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('update', __('Mục menu'), $ex);
        }

        return $item;
    }

    private function createSubMenu($item, $data)
    {
        if (blank($data)) {
            return;
        }
        foreach ($data as $key => $child) {
            $newItem = MenuItem::create([
                'menu_id' => $item->menu_id,
                'parent_id' => $item->id,
                'title' => $child['title'],
                'link' => $child['link'],
                'type' => $child['type'],
                'order' => $key,
                'target_blank' => $child['target_blank'] ?? null,
                'css_class' => $child['css_class'] ?? null,
                'link_disabled' => $child['link_disabled'] ?? null,
            ]);

            if (count($child['children']) > 0) {
                $this->createSubMenu($newItem, $child['children']);
            }
        }
    }

    public function update(MenuItem $term, array $data)
    {
        if (blank($data)) {
            return $term;
        }

        try {
            $term->update($data);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('update', __('Mục menu'), $ex);
        }

        return $term;
    }

    public function delete(MenuItem $item): bool
    {
        try {
            if ($item->delete()) {
                return true;
            }
        } catch (QueryException $ex) {
            if ($ex->getCode() == '23000') {
                throw new IntegrityConstraintViolationOnDeleteException($ex);
            }
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('delete', __('Mục menu'), $ex);
        }

        return false;
    }
}