<?php
namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DiaDiem;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class DiaDiemService
{
    private $resourceName = 'địa điểm';

    public function getList()
    {
        $query = DiaDiem::query();

        return $query->paginate();
    }


    public function findById(int $id)
    {
        return DiaDiem::find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = DiaDiem::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(DiaDiem $diaDiem, array $data)
    {
        if (blank($data)) {
            return $diaDiem;
        }

        try {
            $diaDiem->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $diaDiem;
    }

    public function delete(DiaDiem $diaDiem): bool
    {
        $dia_diem_den_id = $diaDiem->id;
        $existed = DonHang::query()
            ->where('dia_diem_den_id', $dia_diem_den_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Địa điểm này hiện đang có trong đơn hàng. Không thể xóa'));
        }
        DB::beginTransaction();

        try {

            $diaDiem->delete();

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
        $query = DiaDiem::query()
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