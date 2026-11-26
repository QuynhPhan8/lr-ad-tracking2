<?php

namespace App\Modules\DaiLy\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\DaiLy\Models\DaiLy;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class DaiLyCommand
{
    private $resourceName = 'đại lý';

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }
        $item = null;

        try {
            $item = DaiLy::create($data);
        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(DaiLy $daiLy, array $data)
    {
        if (blank($data)) {
            return $daiLy;
        }

        try {
            $daiLy->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $daiLy;
    }

    public function delete(DaiLy $daiLy): bool
    {
        $id = $daiLy->id;
        $existed = DonHang::query()
            ->where('nguoi_gui_id', $id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Người này hiện đang có trong đơn hàng. Không thể xóa'));
        }

        DB::beginTransaction();
        try {

            $daiLy->delete();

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
}