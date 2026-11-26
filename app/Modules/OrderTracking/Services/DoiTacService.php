<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DoiTac;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class DoiTacService
{
    private $resourceName = 'Đối tác';

    public function getList()
    {
        $query = DoiTac::query()
            ->orderBy('id', 'desc');
        return $query->paginate();
    }

    public function findById(int $id)
    {
        return DoiTac::find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = DoiTac::create($data);
        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(DoiTac $doiTac, array $data)
    {
        if (blank($data)) {
            return $doiTac;
        }

        try {
            $doiTac->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $doiTac;
    }

    public function delete(DoiTac $doiTac): bool
    {
        $doi_tac_id = $doiTac->id;
        $existed = DonHang::query()
            ->where('doi_tac_id', $doi_tac_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Đối tác này hiện đang có trong đơn hàng. Không thể xóa'));
        }

        DB::beginTransaction();

        try {

            $doiTac->delete();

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
        $query = DoiTac::query()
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
