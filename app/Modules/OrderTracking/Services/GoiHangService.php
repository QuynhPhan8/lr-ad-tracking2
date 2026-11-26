<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\GoiHang;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class GoiHangService
{
    private $resourceName = 'gói hàng';


    public function findById(int $id)
    {
        return GoiHang::find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = GoiHang::create($data);
        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(GoiHang $goiHang, array $data)
    {
        if (blank($data)) {
            return $goiHang;
        }

        try {
            $goiHang->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $goiHang;
    }

    public function delete(GoiHang $goiHang): bool
    {
        DB::beginTransaction();

        try {

            $goiHang->delete();

            DB::commit();
        } catch (QueryException $ex) {
            DB::rollBack();
            if ($ex->getCode() == '23000') {
                throw new IntegrityConstraintViolationOnDeleteException($ex);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GeneralCrudException('delete', __($this->resourceName), $e);
        }

        return false;
    }

    public function getAsOptions(bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $query = GoiHang::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('ten');

        $list = $query->get()
            ->map(function ($item) {
                return [
                    'label' =>  $item->ten,
                    'value' => $item->id,
                ];
            });
        return $list;
    }
}
