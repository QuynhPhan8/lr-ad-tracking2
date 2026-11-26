<?php
namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\QuocGia;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\KhachHangTuVan;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class QuocGiaService
{
    private $resourceName = 'quốc gia';

    public function getList()
    {
        $query = QuocGia::query();

        return $query->paginate();
    }


    public function findById(int $id)
    {
        return QuocGia::find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = QuocGia::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(QuocGia $quocGia, array $data)
    {
        if (blank($data)) {
            return $quocGia;
        }

        try {
            $quocGia->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $quocGia;
    }

    public function delete(QuocGia $quocGia): bool
    {
        $quoc_gia_id = $quocGia->id;
        $existed = KhachHangTuVan::query()
            ->where('quoc_gia_id', $quoc_gia_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Quốc gia này hiện đang có trong liên hệ. Không thể xóa'));
        }
        DB::beginTransaction();

        try {

            $quocGia->delete();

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
        $query = QuocGia::query()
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