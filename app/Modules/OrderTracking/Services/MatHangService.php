<?php
namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\MatHang;
use App\Modules\OrderTracking\Models\ThongTinKienHang;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class MatHangService
{
    private $resourceName = 'mặt hàng';

    public function getList()
    {
        $query = MatHang::query()

            ->orderby('created_at','desc');
        $list = $query->paginate(20);
        return $list->through(function ($item) {
            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'active' => $item->active,
            ];
        });
    }


    public function findById(int $id)
    {
        return MatHang::find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = MatHang::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(MatHang $matHang, array $data)
    {
        if (blank($data)) {
            return $matHang;
        }

        try {
            $matHang->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $matHang;
    }

    public function delete(MatHang $matHang): bool
    {
        $mat_hang_id = $matHang->id;
        $existed = ThongTinKienHang::query()
            ->where('mat_hang_id', $mat_hang_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Mặt hàng này hiện đang có trong đơn hàng. Không thể xóa'));
        }

        try {

            $matHang->delete();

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
    public function removeMatHang(DonHang $donHang, int $matHangId)
    {
        try {
            $donHang->matHangs()->detach($matHangId);
        } catch (\Exception $e) {
            throw new GeneralException(__('Có lỗi xảy ra khi xoá mặt hàng'), $e);
        }
    }

    public function getAsOptions(bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $query = MatHang::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->where('deactived_at', '=', null)
            ->orderBy('id','desc');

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