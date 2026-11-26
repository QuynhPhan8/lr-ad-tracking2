<?php
namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\LichSuDonHang;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class TinhTrangDonService
{
    private $resourceName = 'tình trạng đơn';

    public function getList()
    {
        $query = TinhTrangDon::query();

        return $query->paginate();
    }


    public function findById(int $id)
    {
        return TinhTrangDon::find($id);
    }

    public function getFirstTinhTrang(){
        $item = TinhTrangDon::where('thu_tu', '=', 1)->first();
        $item = [
                'tinh_trang_id' => $item->id,
                'ten' => $item->ten,
                'thoi_gian_van_chuyen' => now(),
                'local' => '',
                'ghi_chu' => '',
            ];

        return $item;
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = TinhTrangDon::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(TinhTrangDon $tinhTrang, array $data)
    {
        if (blank($data)) {
            return $tinhTrang;
        }

        try {
            $tinhTrang->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $tinhTrang;
    }

    public function delete(TinhTrangDon $tinhTrang): bool
    {
        $tinh_trang_id = $tinhTrang->id;
        $existed = LichSuDonHang::query()
            ->where('tinh_trang_id', $tinh_trang_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Tình trạng này hiện đang có trong đơn hàng. Không thể xóa'));
        }

        DB::beginTransaction();

        try {

            $tinhTrang->delete();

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
        $query = TinhTrangDon::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('thu_tu')
            ->orderBy('ten');

        $list = $query->get()
        ->map(function ($item) {
            return [
                'label' => $item->ten,
                'value' => $item->id,
            ];
        });
        return $list;
    }
}