<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\ChiPhiDanhMuc;
use App\Modules\OrderTracking\Models\ChiPhiHangMuc;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ChiPhiDanhMucService
{
    private $resourceName = 'danh mục chi phí';

    public function getList()
    {
        $query = ChiPhiDanhMuc::query();

        return $query->paginate();
    }

    public function findById(int $id)
    {
        return ChiPhiDanhMuc::find($id);
    }


    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = ChiPhiDanhMuc::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(ChiPhiDanhMuc $chiPhiDanhMuc, array $data)
    {
        if (blank($data)) {
            return $chiPhiDanhMuc;
        }

        try {
            $chiPhiDanhMuc->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $chiPhiDanhMuc;
    }

    public function delete(ChiPhiDanhMuc $chiPhiDanhMuc): bool
    {
        $danh_muc_id = $chiPhiDanhMuc->id;
        $existed = DB::table('chi_phi_phieu')
            ->where('danh_muc_chi_phi_id', $danh_muc_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Danh mục này hiện đang có trong phiếu chi phí. Không thể xóa'));
        }
        DB::beginTransaction();

        try {

            $chiPhiDanhMuc->delete();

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
        $query = ChiPhiDanhMuc::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('ten');

        return $query->get()
            ->map(function ($item) {
                return [
                    'label' => $item->ten,
                    'value' => $item->id,
                ];
            });
    }
}
