<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\ChiPhiHangMuc;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ChiPhiHangMucService
{
    private $resourceName = 'hạng mục chi phí';

    public function getList()
    {
        $query = ChiPhiHangMuc::query()->with('danhMuc');
        $list = $query->paginate(20);

        /** @var LengthAwarePaginator $list */
        $list->through(function($item) {
            return [
                'id'=>$item->id,
                'ten'=>$item->ten,
                'danh_muc' => $item->danhMuc?->ten,
            ];
        });

        return $list;
    }

    public function findById(int $id)
    {
        return ChiPhiHangMuc::find($id);
    }

    public function getHangMuc($danh_muc_id){
        $query = ChiPhiHangMuc::query()
                ->where('danh_muc_id',$danh_muc_id)
                ->get();

        return $query->map(function ($item) {
            return [
                'label' => $item->ten,
                'value' => $item->id,
            ];
        });
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = ChiPhiHangMuc::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(ChiPhiHangMuc $chiPhiHangMuc, array $data)
    {
        if (blank($data)) {
            return $chiPhiHangMuc;
        }

        try {
            $chiPhiHangMuc->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $chiPhiHangMuc;
    }

    public function delete(ChiPhiHangMuc $chiPhiHangMuc): bool
    {
        $chi_phi_id = $chiPhiHangMuc->id;
        $existed = DB::table('chi_phi_phieu_chi_tiet')
            ->where('chi_phi_id', $chi_phi_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Hạng mục chi phí này hiện đang có trong phiếu chi phí. Không thể xóa'));
        }
        DB::beginTransaction();

        try {

            $chiPhiHangMuc->delete();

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

    public function removeChiPhi(ChiPhiPhieu $phieu, int $chiPhiId)
    {
        try {
            $phieu->chiPhis()->detach($chiPhiId);
        } catch (\Exception $e) {
            throw new GeneralException(__('Có lỗi xảy ra khi xoá mặt hàng'), $e);
        }
    }

    public function getAsOptions(bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $query = ChiPhiHangMuc::query()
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
