<?php

namespace App\Modules\OrderTracking\Services\ThongTinNguoi;

use App\Modules\Auth\Models\User;
use App\Modules\Core\Models\Scopes\FilterSearch;
use App\Modules\Core\Models\Scopes\FilterTrashWhen;
use App\Modules\Core\Models\Scopes\FilterWhere;
use App\Modules\Core\Models\Scopes\FilterWhereInCheckbox2;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class ThongTinNguoiQuery
{
    public function getListAdmin()
    {
        $query = ThongTinNguoi::query()
            ->where('type', 'admin')
            ->whereHas('user', function ($query) {
                $query->whereNull('deactived_at');
            })
            ->orderBy('id', 'desc');

        $list = $query->paginate();

        return $list->through(function ($item) {
            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'so_dien_thoai' => $item->so_dien_thoai,
                'dia_chi' => $item->dia_chi,
            ];
        });
    }

    public function getListKhachHang(array $request)
    {
        $query = ThongTinNguoi::query()
            ->with('diaDiem')
            ->where('type', '=', 'khachHang')
            ->filterBy(
                new FilterSearch(['ten', 'id','dia_chi'], Arr::get($request, 'search')),
                new FilterWhere('so_dien_thoai', Arr::get($request, 'filter.sodienthoai')),
                new FilterWhere('loai_khach_hang', Arr::get($request, 'filter.loaikhachhang')),
                new FilterWhereInCheckbox2('nguoi_gui', Arr::get($request, 'filter.nguoigui')),
                new FilterWhereInCheckbox2('nguoi_nhan', Arr::get($request, 'filter.nguoinhan')),
                new FilterTrashWhen(Arr::boolean($request, 'trash')),
                new FilterWhere('nguon_khach_hang', Arr::get($request, 'filter.nguon')),
            )
            ->tap(function ($query) use ($request) {
                match (Arr::get($request, 'sort')) {
                    'id' => $query->orderBy('id', 'asc'),
                    '-id' => $query->orderBy('id', 'desc'),
                    default => $query->latest('id'),
                };
            })
            ->orderBy('id', 'desc');

        $list = $query->paginate(50);
        /** @var LengthAwarePaginator $list */
        return $list->through(function ($item) {

            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'so_dien_thoai' => $item->so_dien_thoai,
                'nguoi_nhan' => $item->nguoi_nhan,
                'nguoi_gui' => $item->nguoi_gui,
                'dia_chi' => $item->dia_chi,
                'image' => $item->image,
                'loai_khach_hang' => $item->loai_khach_hang->getLabel(),
                'canDelete' => $item->can_delete_in24h,
                'nguon_khach_hang' => $item->nguon_khach_hang?->getLabel(),
            ];
        });

    }

    public function getListKhachHangDaiLy(array $request, int $dai_ly_id)
    {
        $query = ThongTinNguoi::query()
            ->with('diaDiem')
            ->where('type', '=', 'khachHang')
            ->where('created_by', '=', $dai_ly_id)
            ->filterBy(
                new FilterSearch('ten', Arr::get($request, 'search')),
                new FilterWhere('so_dien_thoai', Arr::get($request, 'filter.sodienthoai')),
                new FilterWhere('loai_khach_hang', Arr::get($request, 'filter.loaikhachhang')),
                new FilterWhereInCheckbox2('nguoi_gui', Arr::get($request, 'filter.nguoigui')),
                new FilterWhereInCheckbox2('nguoi_nhan', Arr::get($request, 'filter.nguoinhan')),
                new FilterTrashWhen(Arr::boolean($request, 'trash'))
            )
            ->tap(function ($query) use ($request) {
                match (Arr::get($request, 'sort')) {
                    'id' => $query->orderBy('id', 'asc'),
                    '-id' => $query->orderBy('id', 'desc'),
                    default => $query->latest('id'),
                };
            })
            ->orderBy('id', 'desc');

        $list = $query->paginate(50);
        /** @var LengthAwarePaginator $list */
        return $list->through(function ($item) {

            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'so_dien_thoai' => $item->so_dien_thoai,
                'nguoi_nhan' => $item->nguoi_nhan,
                'nguoi_gui' => $item->nguoi_gui,
                'dia_chi' => $item->dia_chi,
                'image' => $item->image,
                'loai_khach_hang' => $item->loai_khach_hang->getLabel(),
                'nguon_khach_hang' => $item->nguon_khach_hang?->getLabel(),
                'canDelete' => $item->can_delete_in24h,
            ];
        });
    }

    public function getThongTin(int $id)
    {
        $query = ThongTinNguoi::with('diaDiem')->find($id);
        // dd($query);
        return [
            'id' => $query->id,
            'ten' => $query->ten,
            'so_dien_thoai' => $query->so_dien_thoai,
            'dia_chi' => $query->dia_chi,
            'nguoi_nhan' => $query->nguoi_nhan,
            'nguoi_gui' => $query->nguoi_gui,
            'loai_khach_hang' => $query->loai_khach_hang?->getLabel(),
            'state' => $query->state,
            'post_code' => $query->post_code,
            'quoc_gia' => $query->diaDiem?->ten,
            'nguon_khach_hang_label' => $query->nguon_khach_hang?->getLabel(),
        ];
    }

    public function findById(int $id)
    {
        $query = ThongTinNguoi::with('diaDiem')->find($id);
        return [
            'id' => $query->id,
            'ten' => $query->ten,
            'so_dien_thoai' => $query->so_dien_thoai,
            'dia_chi' => $query->dia_chi ?? null,
            'state' => $query->state ?? null,
            'nguoi_nhan' => $query->nguoi_nhan ?? null,
            'nguoi_gui' => $query->nguoi_gui ?? null,
            'post_code' => $query->post_code ?? null,
            'dia_diem_id' => $query->dia_diem_id ?? null,
            'da_nhan_hang' => $query->da_nhan_hang ?? null,
            'da_thanh_toan' => $query->da_thanh_toan ?? null,
            'loai_khach_hang_label' => $query->loai_khach_hang ? $query->loai_khach_hang->getLabel() : '',
            'loai_khach_hang' => $query->loai_khach_hang ? $query->loai_khach_hang : '',
            'nguon_khach_hang' => $query->nguon_khach_hang ? $query->nguon_khach_hang : '',
        ];
    }

    public function findInDonHang(int $id)
    {
        $query = ThongTinNguoi::with('diaDiem')->find($id);
        return [
            'id' => $query->id,
            'ten' => $query->ten,
            'phone' => $query->phone,
            'so_dien_thoai' => $query->so_dien_thoai,
            'dia_chi' => $query->dia_chi ?? null,
            'state' => $query->state ?? null,
            'post_code' => $query->post_code ?? null,
            'quoc_gia' => $query->diaDiem?->ten,
            'loai_khach_hang_label' => $query->loai_khach_hang ? $query->loai_khach_hang->getLabel() : '',
            'loai_khach_hang' => $query->loai_khach_hang ? $query->loai_khach_hang : '',
            'nguon_khach_hang' => $query->nguon_khach_hang ? $query->nguon_khach_hang : '',
        ];
    }

    public function getAsOptions(?string $type = null, ?string $loai = null, ?int $dai_ly_id = null, bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $query = ThongTinNguoi::query()
            ->when($type, function ($query, $type) use ($dai_ly_id) {
                $query->where('type', $type);

                if ($type === 'admin') {
                    $query->whereHas('user', function ($query) {
                        $query->whereNull('deactived_at');
                    });
                }

                if ($dai_ly_id) {
                    $query->where('created_by', $dai_ly_id);
                }
            })
            ->when($loai, function ($query, $loai) {
                if ($loai === 'nguoiNhan') {
                    $query->where('nguoi_nhan', true);
                } elseif ($loai === 'nguoiGui') {
                    $query->where('nguoi_gui', true);
                }
            })
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('id', 'desc');
        return $query->get()
            ->map(function ($item) {
                $label = $item->id . ' - ' . $item->ten . ' - ' . $item->so_dien_thoai;
                $user = User::find($item->user_id);
                $chucVu = $user?->getRolesDescription();
                return [
                    'label' => $label,
                    'value' => $item->id,
                    'chuc_vu' => $chucVu,
                ];
            });
    }
}
