<?php

namespace App\Modules\Menu\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Menu\Models\Menu;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class MenuCommand
{
    public function store($data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = Menu::create($data);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('create', __('Menu'), $ex);
        }

        return $item;
    }

    public function update(Menu $term, array $data)
    {
        if (blank($data)) {
            return $term;
        }

        try {
            $term->update($data);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('update', __('Menu'), $ex);
        }

        return $term;
    }

    public function delete(Menu $item): bool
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
            throw new GeneralCrudException('delete', __('Menu'), $ex);
        }

        return false;
    }

}