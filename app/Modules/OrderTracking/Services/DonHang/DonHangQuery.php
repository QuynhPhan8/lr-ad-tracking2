<?php

namespace App\Modules\OrderTracking\Services\DonHang;

use App\Modules\Auth\Models\User;
use App\Modules\Core\Const\TimeIntervals;
use App\Modules\Core\Models\Scopes\DistinctMonths;
use App\Modules\Core\Models\Scopes\FilterInMonth;
use App\Modules\Core\Models\Scopes\FilterSearch;
use App\Modules\Core\Models\Scopes\FilterTrashWhen;
use App\Modules\Core\Models\Scopes\FilterWhere;
use App\Modules\Core\Models\Scopes\FilterWhereHas;
use App\Modules\Core\Models\Scopes\FilterWhereInSelect2;
use App\Modules\Core\Models\Scopes\FilterWhereInSelect3;
use App\Modules\Core\Models\Transforms\AsMonthOption;
use App\Modules\Core\Models\ValueObjects\SelectOption;
use App\Modules\OrderTracking\Const\DonHangCacheKey;
use App\Modules\OrderTracking\Enums\LoaiKhachHang;
use App\Modules\OrderTracking\Enums\PhuongThucVanChuyen;
use App\Modules\OrderTracking\Enums\TypePackage;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use App\Modules\OrderTracking\Models\DiaDiem;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

class DonHangQuery
{
    public function getList(array $request)
    {
        /** @var User */
        $user = Auth::user();

        if (Auth::user()->hasRole('dai-ly')) {
            $query = $this->buildListQuery($request)->where('don_hangs.created_by', '=', $user->id);
        } else {
            $query = $this->buildListQuery($request);
        }

        $list = $query
            ->with(['tinhTrangs'])
            ->join('thong_tin_nguois as nguoi_ban', 'don_hangs.nguoi_ban_hang_id', '=', 'nguoi_ban.id')
            ->leftJoin('thong_tin_nguois as nguoi_gui', 'don_hangs.nguoi_gui_id', '=', 'nguoi_gui.id')
            ->join('thong_tin_nguois as nguoi_nhan', 'don_hangs.nguoi_nhan_id', '=', 'nguoi_nhan.id')
            ->join('dia_diems as dd', 'don_hangs.dia_diem_den_id', '=', 'dd.id')
            ->join('dich_vus as dv', 'don_hangs.dich_vu_id', '=', 'dv.id')
            ->leftJoin('doi_tacs as dt', 'don_hangs.doi_tac_id', '=', 'dt.id')
            ->leftJoin('dai_ly_user as dl', 'don_hangs.dai_ly_id', '=', 'dl.id')
            ->select(
                'don_hangs.*',
                'nguoi_ban.ten as ten_nguoi_ban',
                'nguoi_gui.ten as ten_nguoi_gui',
                'dl.ten_dai_ly as ten_dai_ly',
                'nguoi_nhan.ten as ten_nguoi_nhan',
                'nguoi_gui.loai_khach_hang as loai_khach_hang',
                'dd.ten as ten_dia_diem_den',
                'dv.ten as ten_dich_vu',
                'dv.phuong_thuc_van_chuyen as loai_dich_vu',
                'dt.ten as ten_doi_tac',
            )
            ->tap(function ($query) use ($request) {
                match (Arr::get($request, 'sort')) {
                    'id' => $query->orderBy('id', 'asc'),
                    '-id' => $query->orderBy('id', 'desc'),
                    'ngay_tao' => $query->orderBy('ngay_tao', 'asc'),
                    '-ngay_tao' => $query->orderBy('ngay_tao', 'desc'),
                    default => $query->latest('id'),
                };
            })
            ->orderBy('ngay_tao', 'desc')
            ->paginate(50);

        /** @var LengthAwarePaginator $list */
        $list->through(function ($item) {
            return [
                'id' => $item->id,
                'ngay_tao' => $item->ngay_tao?->formatDateTimeDMY(),
                'thoi_gian_giao_du_kien' => $item->thoi_gian_giao_du_kien,
                'ten_mat_hang' => $item->ten_mat_hang,
                'ghi_chu' => $item->ghi_chu,
                'ten_nguoi_ban' => $item->ten_nguoi_ban,
                'ten_nguoi_gui' => $item->ten_nguoi_gui ?: null,
                'ten_dai_ly' => $item->ten_dai_ly ?: null,
                'ten_nguoi_nhan' => $item->ten_nguoi_nhan,
                'loai_khach_hang' => LoaiKhachHang::tryFrom($item->loai_khach_hang)?->getLabel(),
                'tinh_trang_hien_tai' => $item->tinh_trang_hien_tai,
                'so_van_don_noi_bo' => $item->so_van_don_noi_bo,
                'so_van_don_chuyen_tiep' => $item->so_van_don_chuyen_tiep,
                'ma_noi_dia' => $item->ma_noi_dia,
                'nguon_khach_hang_icon' => $item->nguon_khach_hang?->getIcon(),
                'nguon_khach_hang_label' => $item->nguon_khach_hang?->getLabel(),
                'diem_den' => $item->ten_dia_diem_den,
                'da_thanh_toan_dai_ly' => $item->da_thanh_toan_dai_ly,
                'khach_da_thanh_toan' => $item->da_thanh_toan,
                'khach_da_nhan_hang' => $item->da_nhan_hang,
                'can_xuat_don' => $item->can_xuat_don,
                'gross_weight' => Number::format($item->gross_weight ?? 0),
                'chargeable_weight' => Number::format($item->chargeable_weight ?? 0),
                'hoa_hong' => Number::format($item->hoa_hong ?? 0),
                'thuong_hoa_hong' => Number::format($item->thuong_hoa_hong ?? 0),
                'cuoc_lalamove' => Number::format($item->cuoc_lalamove ?? 0),
                'cuoc_ban' => Number::format($item->cuoc_ban ?? 0),
                'cuoc_ban_le' => Number::format($item->cuoc_ban_le ?? 0),
                'cuoc_dai_ly' => Number::format($item->cuoc_dai_ly ?? 0),
                'phu_thu' => Number::format($item->phu_thu ?? 0),
                'giam_gia' => Number::format($item->giam_gia ?? 0),
                'loi_nhuan' => Number::format($item->loi_nhuan ?? 0),
                'loi_nhuan_gop_tong' => Number::format($item->loi_nhuan_gop_tong ?? 0),
                'ty_suat_loi_nhuan' => Number::format($item->ty_suat_loi_nhuan ?? 0),
                'cuoc_den_bu' => Number::format($item->cuoc_den_bu ?? 0),
                'tien_thu_thieu' => Number::format($item->tien_thu_thieu ?? 0),
                'vat' => Number::format($item->tinh_vat ?? 0),
                'tong_cuoc_ban' => Number::format($item->total_cuoc_ban_vat ?? 0),
                // 'tong_cuoc_ban_vat' => Number::format($item->totalCuocBanVAT ?? 0),
                'dich_vu' => $item->ten_dich_vu,
                'loai_dich_vu' => PhuongThucVanChuyen::tryFrom($item->loai_dich_vu)?->getLabel(),
                'doi_tac' => $item->ten_doi_tac,
                'canDelete' => $item->can_delete_in24h,
                'trashed' => $item->trashed(),
                'draft' => $item->draft(),
                'locked' => $item->locked(),
                'has_document_photos' => (bool) $item->document_photos ? true : false,
                'has_vat_photos' => (bool) $item->vat_photos ? true : false,
                'has_sender_photos' => (bool) $item->sender_photos ? true : false,

                'document_photo_count' => $item->document_photo_count,
                'vat_photo_count' => $item->vat_photo_count,
                'sender_photo_count' => $item->sender_photo_count,

                'document_photo_urls' => $item->document_photo_urls,
                'vat_photo_urls' => $item->vat_photo_urls,
                'sender_photo_urls' => $item->sender_photo_urls,
            ];
        });

        return $list;
    }

    public function getListStats(array $request)
    {

        /** @var User */
        $user = Auth::user();

        if (Auth::user()->hasRole('dai-ly')) {
            $query = $this->buildListQuery($request)->where('don_hangs.created_by', '=', $user->id);
        } else {
            $query = $this->buildListQuery($request);
        }

        $sum = $query->clone()
            ->select([
                DB::raw('sum(cuoc_lalamove) as sum_cuoc_lalamove'),
                DB::raw('sum(cuoc_ban) as sum_cuoc_ban'),
                DB::raw('sum(cuoc_ban_le) as sum_cuoc_ban_le'),
                DB::raw('sum(cuoc_dai_ly) as sum_cuoc_dai_ly'),
                DB::raw('sum(cuoc_den_bu) as sum_cuoc_den_bu'),
                DB::raw('sum(phu_thu) as sum_phu_thu'),
                DB::raw('sum(giam_gia) as sum_giam_gia'),
                DB::raw('sum(loi_nhuan) as sum_loi_nhuan'),
                DB::raw('sum(loi_nhuan_gop_tong) as sum_loi_nhuan_gop_tong'),
                DB::raw('sum(tien_thu_thieu) as sum_tien_thu_thieu'),
                DB::raw('sum(thuong_hoa_hong) as sum_thuong_hoa_hong'),
                DB::raw('sum(chargeable_weight) as sum_chargeable_weight'),
                DB::raw('sum(gross_weight) as sum_gross_weight'),
                DB::raw('sum(cuoc_ban) + sum(cuoc_ban_le) + sum(phu_thu) - sum(giam_gia) as sum_tong_cuoc_ban'),
                DB::raw('SUM((COALESCE(vat, 0)/ 100) * (COALESCE(cuoc_ban, 0) + COALESCE(cuoc_ban_le, 0) + COALESCE(phu_thu, 0) - COALESCE(giam_gia, 0))) AS sum_vat'),
                DB::raw('SUM(((COALESCE(cuoc_ban, 0) + COALESCE(cuoc_ban_le, 0) + COALESCE(phu_thu, 0) - COALESCE(giam_gia, 0))* ((100 + COALESCE(vat, 0)) / 100))) AS sum_tong_cuoc_vat'),
            ])->first();

        $total_cuoc_lalamove = (float) $sum->sum_cuoc_lalamove;
        $total_cuoc_ban = (float) $sum->sum_cuoc_ban;
        $total_cuoc_ban_le = (float) $sum->sum_cuoc_ban_le;
        $total_cuoc_dai_ly = (float) $sum->sum_cuoc_dai_ly;
        $total_phu_thu = (float) $sum->sum_phu_thu;
        $total_loi_nhuan = (float) $sum->sum_loi_nhuan;
        $total_loi_nhuan_gop_tong = (float) $sum->sum_loi_nhuan_gop_tong;
        $total_cuoc_den_bu = (float) $sum->sum_cuoc_den_bu;
        $total_tien_thu_thieu = (float) $sum->sum_tien_thu_thieu;
        $total_thuong_hoa_hong = (float) $sum->sum_thuong_hoa_hong;
        $total_chargeable_weight = (float) $sum->sum_chargeable_weight;
        $total_gross_weight = (float) $sum->sum_gross_weight;
        $total_vat = (float) $sum->sum_vat;
        $total_tong_cuoc_ban = (float) $sum->sum_tong_cuoc_ban;
        $total_tong_cuoc_vat = (float) $sum->sum_tong_cuoc_vat;
        $total_giam_gia = (float) $sum->sum_giam_gia;
        $avg_ty_suat_loi_nhuan = $total_tong_cuoc_vat > 0 ? round(($total_loi_nhuan_gop_tong / $total_tong_cuoc_vat) * 100, 2) : 0;
        // $total_cuoc_ban_phu_thu = $total_cuoc_ban - $total_phu_thu_doi_tac + $total_phu_thu_noi_bo + $total_bao_hiem;

        return [
            'sum' => [
                'chargeable_weight' => Number::format($total_chargeable_weight),
                'gross_weight' => Number::format($total_gross_weight),
                'cuoc_den_bu' => Number::format($total_cuoc_den_bu),
                'cuoc_ban' => Number::format($total_cuoc_ban),
                'cuoc_ban_le' => Number::format($total_cuoc_ban_le),
                'cuoc_lalamove' => Number::format($total_cuoc_lalamove),
                'cuoc_dai_ly' => Number::format($total_cuoc_dai_ly),
                'phu_thu' => Number::format($total_phu_thu),
                'loi_nhuan' => Number::format($total_loi_nhuan),
                'loi_nhuan_gop_tong' => Number::format($total_loi_nhuan_gop_tong),
                'ty_suat_loi_nhuan' => Number::format($avg_ty_suat_loi_nhuan),
                'tien_thu_thieu' => Number::format($total_tien_thu_thieu),
                'thuong_hoa_hong' => Number::format($total_thuong_hoa_hong),
                'vat' => Number::format($total_vat),
                // 'tong_cuoc_ban' => Number::format($total_tong_cuoc_ban),
                'giam_gia' => Number::format($total_giam_gia),
                'tong_cuoc_ban' => Number::format($total_tong_cuoc_vat),
            ],
        ];
    }

    private function buildListQuery(array $request): Builder
    {
        $query = DonHang::query()
            ->when(Arr::get($request, 'filter.tinhtrang'), function ($query, $tinhtrang) {
                $tinhTrangDon = TinhTrangDon::find($tinhtrang);
                $tenTinhTrang = $tinhTrangDon->ten;
                $query->where('tinh_trang_hien_tai', $tenTinhTrang);
            })
            ->when(Arr::get($request, 'filter.loaikhachhang'), function ($query, $loaikhachhang) {
                $query->whereHas('nguoiGui', function ($q) use ($loaikhachhang) {
                    $q->where('loai_khach_hang', $loaikhachhang);
                });
            })
            ->when(Arr::get($request, 'filter.loaidichvu'), function ($query, $loaidichvu) {
                $query->whereHas('dichVus', function ($q) use ($loaidichvu) {
                    $q->where('phuong_thuc_van_chuyen', $loaidichvu);
                });
            })
            ->when(Arr::get($request, 'filter.ngay'), function ($query, $ngay) {
                $date = Carbon::parse($ngay)->startOfDay();
                $query->whereDate('ngay_tao', $date);
            })
            ->when(Arr::get($request, 'filter.ngaybatdau'), function ($query, $ngaybatdau) {
                $startDate = Carbon::parse($ngaybatdau)->startOfDay();
                $query->whereDate('ngay_tao', '>=', $startDate);
            })
            ->when(Arr::get($request, 'filter.ngayketthuc'), function ($query, $ngayketthuc) {
                $endDate = Carbon::parse($ngayketthuc)->endOfDay();
                $query->whereDate('ngay_tao', '<=', $endDate);
            })
            ->when(Arr::get($request, 'filter.canxuatdon'), function ($query, $canxuatdon) {
                $canxuatdon = $canxuatdon ? 1 : 0;
                $query->where('can_xuat_don', $canxuatdon);
            })
            ->filterBy(
                new FilterSearch(['so_van_don_noi_bo'], Arr::get($request, 'search')),
                new FilterWhereInSelect2('da_thanh_toan_dai_ly', Arr::get($request, 'filter.daThanhToanDaiLy')),
                new FilterWhereInSelect2('don_hangs.da_thanh_toan', Arr::get($request, 'filter.khachChuaThanhToan')),
                new FilterWhereInSelect2('don_hangs.da_nhan_hang', Arr::get($request, 'filter.khachChuaNhanHang')),
                new FilterWhereInSelect2('can_xuat_don', Arr::get($request, 'filter.canxuatdon')),
                new FilterWhereInSelect3('loi_nhuan', Arr::get($request, 'filter.loinhuan')),
                new FilterWhereInSelect3('phu_thu', Arr::get($request, 'filter.phuthu')),
                new FilterWhereInSelect3('cuoc_dai_ly', Arr::get($request, 'filter.cuocdaily')),
                new FilterInMonth('ngay_tao', Arr::get($request, 'filter.month')),
                new FilterWhereHas('nguoiBanHang', Arr::get($request, 'filter.nguoiban')),
                new FilterWhereHas('nguoiGui', Arr::get($request, 'filter.nguoigui')),
                new FilterWhereHas('nguoiNhan', Arr::get($request, 'filter.nguoinhan')),
                new FilterWhereHas('dichVus', Arr::get($request, 'filter.dichvu')),
                new FilterWhereHas('diaDiemDen', Arr::get($request, 'filter.diadiem')),
                new FilterWhereHas('doiTacs', Arr::get($request, 'filter.doitac')),
                new FilterWhere('don_hangs.nguon_khach_hang', Arr::get($request, 'filter.nguon')),
                new FilterTrashWhen(Arr::boolean($request, 'trash'))
            );
        $draft = Arr::get($request, 'draft');

        if ($draft) {
            return $query->whereNotNull('don_nhap');
        }
        return $query->whereNull('don_nhap');

    }

    public function getTinhTrang(int $don_hang_id)
    {
        // sử dụng truy vấn để bớt câu query
        $query = DB::table('tinh_trang_dons as tt')
            ->join('lich_su_don_hangs as ls', 'tt.id', '=', 'ls.tinh_trang_id')
            ->where('ls.don_hang_id', '=', $don_hang_id)
            ->orderBy('ls.thoi_gian_van_chuyen', 'desc')
            ->get();

        return $query->map(function ($item) {
            return [
                'id' => $item->id,
                'tinh_trang_id' => $item->tinh_trang_id,
                'ten' => $item->ten,
                'thoi_gian_van_chuyen' => Carbon::parse($item->thoi_gian_van_chuyen)->formatDateTime(),
                'thoi_gian_van_chuyen_form' => $item->thoi_gian_van_chuyen,
                'local' => $item->local,
                'ghi_chu' => $item->ghi_chu,
            ];
        });
    }

    public function getMatHang(int $don_hang_id)
    {
        $query = DB::table('mat_hangs as mh')
            ->join('thong_tin_kien_hangs as kh', 'mh.id', '=', 'kh.mat_hang_id')
            ->where('kh.don_hang_id', '=', $don_hang_id)
            ->get();

        return $query->map(function ($item) {
            $dia_diem = $item->dia_diem_id ? DiaDiem::find($item->dia_diem_id)->ten : '';

            return [
                'id' => $item->id,
                'mat_hang_id' => $item->mat_hang_id,
                'ten_mat_hang' => $item->ten,
                'so_luong' => $item->so_luong ?? 0,
                'dia_diem_id' => $item->dia_diem_id,
                'dia_diem' => $dia_diem,
                'don_vi' => $item->don_vi,
                'don_gia' => $item->don_gia ?? 0,
                'tong_cong' => $item->tong_cong,
                'ghi_chu' => $item->ghi_chu,
            ];
        });
    }

    public function getGoiHang(int $don_hang_id)
    {
        $query = DB::table('goi_hangs as gh')
            ->where('gh.don_hang_id', '=', $don_hang_id)
            ->get();

        return $query->map(function ($item) {
            $photos = json_decode($item->photos ?? '[]', true) ?: [];
            return [
                'id' => $item->id,
                'so_kien' => $item->so_kien,
                'type' => $item->type,
                'type_label' => TypePackage::tryFrom($item->type)?->getLabel(),
                'length' => $item->length ?? 0,
                'width' => $item->width ?? 0,
                'height' => $item->height ?? 0,
                'weight' => $item->weight ?? 0,
                'convert_weight' => $item->convert_weight ?? 0,
                'ma_giao_noi_dia' => $item->ma_giao_noi_dia,
                'photos' => $photos,
                'photo_urls' => array_map(
                    fn ($path) => Storage::disk('public')->url($path),
                    $photos
                ),
                'pending_photos' => [],
                'removed_photos' => [],
            ];
        });
    }

    public function getQueryShow(Carbon $month)
    {
        $query = DonHang::query()
            ->join('thong_tin_nguois as nguoi_ban', 'don_hangs.nguoi_ban_hang_id', '=', 'nguoi_ban.id')
            ->leftJoin('thong_tin_nguois as nguoi_gui', 'don_hangs.nguoi_gui_id', '=', 'nguoi_gui.id')
            ->join('thong_tin_nguois as nguoi_nhan', 'don_hangs.nguoi_nhan_id', '=', 'nguoi_nhan.id')
            ->join('dia_diems as dd', 'don_hangs.dia_diem_den_id', '=', 'dd.id')
            ->join('dich_vus as dv', 'don_hangs.dich_vu_id', '=', 'dv.id')
            ->whereMonth('don_hangs.ngay_tao', $month->month)
            ->whereYear('don_hangs.ngay_tao', $month->year);

        $total_count_don_hang = $query->count();

        $totalDonHangHomNay = $query->clone()
            ->whereDate('don_hangs.ngay_tao', now())
            ->distinct('don_hangs.id')
            ->count('don_hangs.id');

        $total = $query->clone()
            ->select([
                DB::raw('sum(chargeable_weight) as sum_chargeable_weight'),
                DB::raw('SUM((COALESCE(cuoc_ban, 0) + COALESCE(cuoc_ban_le, 0) + COALESCE(phu_thu, 0) - COALESCE(giam_gia, 0)) * (100 + COALESCE(vat, 0)) / 100) as sum_tong_cuoc_ban'),
                DB::raw('sum(loi_nhuan) as sum_loi_nhuan'),
                DB::raw('sum(loi_nhuan_gop_tong) as sum_loi_nhuan_gop_tong'),
                DB::raw('sum(cuoc_dai_ly) as sum_cuoc_dai_ly'),
                DB::raw('SUM(CASE WHEN don_hangs.da_thanh_toan_dai_ly = 0 THEN cuoc_dai_ly ELSE 0 END) AS sum_cuoc_dai_ly_unpaid'),
                DB::raw('SUM(CASE WHEN don_hangs.da_thanh_toan = 0
                        THEN (COALESCE(cuoc_ban, 0) + COALESCE(cuoc_ban_le, 0) + COALESCE(phu_thu, 0) - COALESCE(giam_gia, 0)) ELSE 0 END) AS sum_khach_chua_thanh_toan
                '),
                DB::raw('COUNT(CASE WHEN don_hangs.da_nhan_hang = 0 THEN 1 ELSE NULL END) AS so_don_chua_nhan'),
            ])
            ->reorder()
            ->first();

        $topNguoiBanHang = $query->clone()
            ->select(
                'don_hangs.nguoi_ban_hang_id as nguoi_ban_hang_id',
                'nguoi_ban.ten as ten',
                DB::raw('SUM(COALESCE(don_hangs.cuoc_ban, 0) + COALESCE(don_hangs.cuoc_ban_le, 0) + COALESCE(don_hangs.phu_thu, 0) - COALESCE(don_hangs.giam_gia, 0)) AS tong_cuoc_ban'),
                DB::raw('COUNT(*) AS so_don_hang')
            )
            ->groupBy('don_hangs.nguoi_ban_hang_id', 'nguoi_ban.ten')
            ->orderByDesc('tong_cuoc_ban')
            ->limit(10)
            ->get();
        /** @var LengthAwarePaginator $list */
        $topNguoiBanHang = $topNguoiBanHang->map(function ($item) {
            return [
                'nguoi_ban_hang_id' => $item->nguoi_ban_hang_id,
                'ten' => $item->ten,
                'tong_cuoc_ban' => Number::format($item->tong_cuoc_ban),
                'so_don_hang' => Number::format($item->so_don_hang),
            ];
        });

        $total_khach_hang = $query->clone()
            ->select(
                'don_hangs.nguoi_gui_id as nguoi_gui_id',
                'nguoi_gui.ten as ten',
                DB::raw('SUM(COALESCE(don_hangs.cuoc_ban, 0) + COALESCE(don_hangs.cuoc_ban_le, 0) + COALESCE(don_hangs.phu_thu, 0) - COALESCE(don_hangs.giam_gia, 0)) AS tong_cuoc_ban'),
                DB::raw('COUNT(*) AS so_don_hang')
            )
            // ->where('don_hangs.da_thanh_toan', 1)
            ->groupBy('don_hangs.nguoi_gui_id', 'nguoi_gui.ten')
            ->orderByDesc('tong_cuoc_ban')
            ->get();
        $total_count_khach_hang = $total_khach_hang->count();
        /** @var LengthAwarePaginator $list */
        $topKhachHang = $total_khach_hang->take(10)->map(function ($item) {
            return [
                'nguoi_gui_id' => $item->nguoi_gui_id,
                'ten' => $item->ten,
                'tong_cuoc_ban' => Number::format($item->tong_cuoc_ban),
                'so_don_hang' => Number::format($item->so_don_hang),
            ];
        });

        $topDiaDiemDen = $query->clone()
            ->select(
                'don_hangs.dia_diem_den_id as dia_diem_den_id',
                'dd.ten as ten',
                DB::raw('SUM(COALESCE(don_hangs.cuoc_ban, 0) + COALESCE(don_hangs.cuoc_ban_le, 0) + COALESCE(don_hangs.phu_thu, 0) - COALESCE(don_hangs.giam_gia, 0)) AS tong_gia_tri')
            )
            ->groupBy('don_hangs.dia_diem_den_id', 'dd.ten')
            ->orderByDesc('tong_gia_tri')
            ->limit(10)
            ->get();

        $topDiaDiemDenKG = $query->clone()
            ->select(
                'don_hangs.dia_diem_den_id as dia_diem_den_id',
                'dd.ten as ten',
                DB::raw('sum(chargeable_weight) as tong_gia_tri')
            )
            ->groupBy('don_hangs.dia_diem_den_id', 'dd.ten')
            ->orderByDesc('tong_gia_tri')
            ->limit(10)
            ->get();

        $countNewKH = ThongTinNguoi::query()
            ->whereMonth('thong_tin_nguois.created_at', $month ->month)
            ->whereYear('thong_tin_nguois.created_at', $month ->year)
            ->where('loai_khach_hang', '=', 'moi')
            ->count();

        $queryChiPhi = ChiPhiPhieu::query()
            ->whereNotNull('chi_phi_phieu.ngay_tao')
            ->whereMonth('chi_phi_phieu.ngay_tao', $month ->month)
            ->whereYear('chi_phi_phieu.ngay_tao', $month ->year)
            ->select(DB::raw('SUM(tong_tien) AS sum_tong_chi_phi'))
            ->first();

        $totalLoiNhuan = $query->clone()
            ->selectRaw('
                SUM(
                    CASE
                        WHEN COALESCE(cuoc_dai_ly, 0) > 0
                        THEN (
                            COALESCE(cuoc_ban, 0)
                            + COALESCE(cuoc_ban_le, 0)
                            + COALESCE(phu_thu, 0)
                            - COALESCE(giam_gia, 0)
                            - COALESCE(cuoc_dai_ly, 0)
                        )
                        ELSE 0
                    END
                ) as sum_loi_nhuan
            ')
            ->reorder()
            ->value('sum_loi_nhuan');

        $tongChiPhi = $queryChiPhi->sum_tong_chi_phi ?? 0;
        $loiNhuanGoc = $total->sum_loi_nhuan ?? 0;
        $doanhThu = $total->sum_tong_cuoc_ban ?? 0;
        $cuocDL = $total->sum_cuoc_dai_ly ?? 0;
        $loiNhuanTheoCDL = $totalLoiNhuan - $tongChiPhi;
        $loiNhuanGopKhongTru = $total->sum_loi_nhuan_gop_tong ?? 0;
        $tiSuatLN = $doanhThu > 0 ? ($loiNhuanGopKhongTru / $doanhThu) * 100 : 0;

        return [
            'donHang' => [
                'doanh_thu' => Number::format($doanhThu),
                'loi_nhuan' => Number::format($loiNhuanTheoCDL),
                'loi_nhuan_gop' => Number::format($loiNhuanGopKhongTru),
                'tong_cuoc_dai_ly' => Number::format($cuocDL),
                'ti_suat_loi_nhuan' => Number::format($tiSuatLN),
                'tong_don_hang' => Number::format($total_count_don_hang ?? 0),
                'tong_khach_hang' => Number::format($total_count_khach_hang ?? 0),
                'tong_can_nang' => Number::format($total->sum_chargeable_weight ?? 0),
                'tong_chua_thanh_dai_ly' => Number::format($total->sum_cuoc_dai_ly_unpaid ?? 0),
                'tong_khach_chua_thanh_toan' => Number::format($total->sum_khach_chua_thanh_toan ?? 0),
                'tong_chi_phi' => Number::format($tongChiPhi),
                'tong_don_chua_giao' => $total->so_don_chua_nhan ?? 0,
            ],
            'khachHangTableData' => $topKhachHang,
            'nhanVienTableData' => $topNguoiBanHang,
            'topDiaDiem' => $topDiaDiemDen->toArray(),
            'topDiaDiemDenKG' => $topDiaDiemDenKG->toArray(),
            'countNewKH' => $countNewKH ?? 0,
            'totalDonHangHomNay' => $totalDonHangHomNay ?? 0,
        ];

    }

    public function getQueryShowByDL(Carbon $month)
    {
        $dai_ly_id = Auth::user()->id;

        $query = DonHang::query()
            ->join('thong_tin_nguois as nguoi_ban', 'don_hangs.nguoi_ban_hang_id', '=', 'nguoi_ban.id')
            ->leftJoin('thong_tin_nguois as nguoi_gui', 'don_hangs.nguoi_gui_id', '=', 'nguoi_gui.id')
            ->join('thong_tin_nguois as nguoi_nhan', 'don_hangs.nguoi_nhan_id', '=', 'nguoi_nhan.id')
            ->join('dia_diems as dd', 'don_hangs.dia_diem_den_id', '=', 'dd.id')
            ->join('dich_vus as dv', 'don_hangs.dich_vu_id', '=', 'dv.id')
            ->whereMonth('don_hangs.ngay_tao', $month->month)
            ->whereYear('don_hangs.ngay_tao', $month->year)
            ->where('don_hangs.created_by', $dai_ly_id);

        $total_count_don_hang = $query->count();
        
        $totalDonHangHomNay = $query->clone()
            ->whereDate('don_hangs.ngay_tao', now())
            ->distinct('don_hangs.id')
            ->count('don_hangs.id');

        $total = $query->clone()
            ->select([
                DB::raw('sum(chargeable_weight) as sum_chargeable_weight'),
                DB::raw('SUM((COALESCE(cuoc_ban, 0) + COALESCE(cuoc_ban_le, 0) + COALESCE(phu_thu, 0) - COALESCE(giam_gia, 0)) * (100 + COALESCE(vat, 0)) / 100) as sum_tong_cuoc_ban'),
                DB::raw('sum(loi_nhuan) as sum_loi_nhuan'),
                DB::raw('sum(loi_nhuan_gop_tong) as sum_loi_nhuan_gop_tong'),
                DB::raw('sum(cuoc_dai_ly) as sum_cuoc_dai_ly'),
                DB::raw('SUM(CASE WHEN don_hangs.da_thanh_toan_dai_ly = 0 THEN cuoc_dai_ly ELSE 0 END) AS sum_cuoc_dai_ly_unpaid'),
                DB::raw('SUM(CASE WHEN don_hangs.da_thanh_toan = 0
                        THEN (COALESCE(cuoc_ban, 0) + COALESCE(cuoc_ban_le, 0) + COALESCE(phu_thu, 0) - COALESCE(giam_gia, 0)) ELSE 0 END) AS sum_khach_chua_thanh_toan
                '),
                DB::raw('COUNT(CASE WHEN don_hangs.da_nhan_hang = 0 THEN 1 ELSE NULL END) AS so_don_chua_nhan'),
            ])
            ->reorder()
            ->first();

        $topDiaDiemDen = $query->clone()
            ->select(
                'don_hangs.dia_diem_den_id as dia_diem_den_id',
                'dd.ten as ten',
                DB::raw('SUM(COALESCE(don_hangs.cuoc_ban, 0) + COALESCE(don_hangs.cuoc_ban_le, 0) + COALESCE(don_hangs.phu_thu, 0) - COALESCE(don_hangs.giam_gia, 0)) AS tong_gia_tri')
            )
            ->groupBy('don_hangs.dia_diem_den_id', 'dd.ten')
            ->orderByDesc('tong_gia_tri')
            ->limit(10)
            ->get();

        $topDiaDiemDenKG = $query->clone()
            ->select(
                'don_hangs.dia_diem_den_id as dia_diem_den_id',
                'dd.ten as ten',
                DB::raw('sum(chargeable_weight) as tong_gia_tri')
            )
            ->groupBy('don_hangs.dia_diem_den_id', 'dd.ten')
            ->orderByDesc('tong_gia_tri')
            ->limit(10)
            ->get();

        $countNewKH = ThongTinNguoi::query()
            ->whereMonth('thong_tin_nguois.created_at', $month ->month)
            ->whereYear('thong_tin_nguois.created_at', $month ->year)
            ->where('loai_khach_hang', '=', 'moi')
            ->where('created_by', '=', $dai_ly_id)
            ->count();

        $totalLoiNhuan = $query->clone()
            ->selectRaw('
                SUM(
                    CASE
                        WHEN COALESCE(cuoc_dai_ly, 0) > 0
                        THEN (
                            COALESCE(cuoc_ban, 0)
                            + COALESCE(cuoc_ban_le, 0)
                            + COALESCE(phu_thu, 0)
                            - COALESCE(giam_gia, 0)
                            - COALESCE(cuoc_dai_ly, 0)
                        )
                        ELSE 0
                    END
                ) as sum_loi_nhuan
            ')
            ->reorder()
            ->value('sum_loi_nhuan');

        $tongChiPhi = $queryChiPhi->sum_tong_chi_phi ?? 0;
        $loiNhuanGoc = $total->sum_loi_nhuan ?? 0;
        $doanhThu = $total->sum_tong_cuoc_ban ?? 0;
        $cuocDL = $total->sum_cuoc_dai_ly ?? 0;
        $loiNhuanTheoCDL = $totalLoiNhuan - $tongChiPhi;
        $loiNhuanGopKhongTru = $total->sum_loi_nhuan_gop_tong ?? 0;
        $tiSuatLN = $doanhThu > 0 ? ($loiNhuanGopKhongTru / $doanhThu) * 100 : 0;

        return [
            'donHang' => [
                'doanh_thu' => Number::format($doanhThu),
                'loi_nhuan' => Number::format($loiNhuanTheoCDL),
                'loi_nhuan_gop' => Number::format($loiNhuanGopKhongTru),
                'tong_cuoc_dai_ly' => Number::format($cuocDL),
                'ti_suat_loi_nhuan' => Number::format($tiSuatLN),
                'tong_don_hang' => Number::format($total_count_don_hang ?? 0),
                'tong_khach_hang' => Number::format($total_count_khach_hang ?? 0),
                'tong_can_nang' => Number::format($total->sum_chargeable_weight ?? 0),
                'tong_chua_thanh_dai_ly' => Number::format($total->sum_cuoc_dai_ly_unpaid ?? 0),
                'tong_khach_chua_thanh_toan' => Number::format($total->sum_khach_chua_thanh_toan ?? 0),
                'tong_chi_phi' => Number::format($tongChiPhi),
                'tong_don_chua_giao' => $total->so_don_chua_nhan ?? 0,
            ],
            'khachHangTableData' => [],
            'nhanVienTableData' => [],
            'topDiaDiem' => $topDiaDiemDen->toArray(),
            'topDiaDiemDenKG' => $topDiaDiemDenKG->toArray(),
            'countNewKH' => $countNewKH ?? 0,
            'totalDonHangHomNay' => $totalDonHangHomNay ?? 0,
        ];

    }

    public function getListTotalDonHang(Carbon $month)
    {
        $query = DonHang::query()
            ->selectRaw('
                YEAR(ngay_tao) as year,
                MONTH(ngay_tao) as month,
                SUM(
                    (
                        COALESCE(don_hangs.cuoc_ban, 0)
                        + COALESCE(don_hangs.cuoc_ban_le, 0)
                        + COALESCE(don_hangs.phu_thu, 0)
                        - COALESCE(don_hangs.giam_gia, 0)
                    ) * (100 + COALESCE(don_hangs.vat, 0)) / 100
                ) as tong_cuoc_ban
            ')
            ->whereYear('don_hangs.ngay_tao', $month->year)
            ->groupByRaw('YEAR(ngay_tao), MONTH(ngay_tao)')
            ->orderByRaw('YEAR(ngay_tao), MONTH(ngay_tao)')
            ->get();

        return $query->toArray();
    }

    public function getListTotalDonHangByDaiLy(Carbon $month)
    {
        $dai_ly_id = Auth::user()->id;

        $query = DonHang::query()
            ->selectRaw('
                YEAR(ngay_tao) as year,
                MONTH(ngay_tao) as month,
                SUM(
                    (
                        COALESCE(don_hangs.cuoc_ban, 0)
                        + COALESCE(don_hangs.cuoc_ban_le, 0)
                        + COALESCE(don_hangs.phu_thu, 0)
                        - COALESCE(don_hangs.giam_gia, 0)
                    ) * (100 + COALESCE(don_hangs.vat, 0)) / 100
                ) as tong_cuoc_ban
            ')
            ->whereYear('don_hangs.ngay_tao', $month->year)
            ->where('don_hangs.created_by', $dai_ly_id)
            ->groupByRaw('YEAR(ngay_tao), MONTH(ngay_tao)')
            ->orderByRaw('YEAR(ngay_tao), MONTH(ngay_tao)')
            ->get();

        return $query->toArray();
    }

    // public function getPublishedMonths()
    // {
    //     /** @var array */
    //     return Cache::rememberWithGroup(
    //         DonHangCacheKey::Group,
    //         DonHangCacheKey::PublishedMonths,
    //         TimeIntervals::Month,
    //         function () {
    //             return DonHang::query()
    //                 ->tap(new DistinctMonths('ngay_tao'))
    //                 ->get()
    //                 ->transform(new AsMonthOption())
    //                 ->tap(function (Collection $collection) {
    //                     if ($collection->doesntContain('value', 'current')) {
    //                         $collection->prepend(SelectOption::make(__('Tháng này'), 'current'));
    //                     }
    //                 })
    //                 ->prepend(SelectOption::make(__('Tất cả các ngày')))
    //                 ->all();
    //         }
    //     );
    // }

    public function getPublishedMonths(): array
    {
        $monthKey = now()->format('Ym');

        return Cache::rememberWithGroup(
            DonHangCacheKey::Group,
            DonHangCacheKey::PublishedMonths . ':' . $monthKey,
            TimeIntervals::Month,
            function () {
                return DonHang::query()
                    ->tap(new DistinctMonths('ngay_tao'))
                    ->get()
                    ->transform(new AsMonthOption())
                    ->tap(function (Collection $collection) {
                        if ($collection->doesntContain('value', 'current')) {
                            $collection->prepend(
                                SelectOption::make(__('Tháng này'), 'current')
                            );
                        }
                    })
                    ->prepend(SelectOption::make(__('Tất cả các ngày')))
                    ->values()
                    ->all();
            }
        );
    }

    public function findById(int $id)
    {
        $item = DonHang::query()->find($id);
        $item['tinhTrangs'] = $this->getTinhTrang($item->id);

        return $item;
    }

    public function getListMaNoiBo(int $doi_tac_id, bool $hasPlaceholder = false, int $exclude = null)
    {
        $query = DonHang::query()
            ->when($doi_tac_id, function ($query, $doi_tac_id) {
                $query->where('doi_tac_id', '=', $doi_tac_id);
            })
            ->when($exclude, function ($query, $exclude) {
                $query->where('so_van_don_noi_bo', '!=', $exclude);
            });

        return $query->get()
            ->map(function ($item) {
                $nguoiNhan = ThongTinNguoi::find($item->nguoi_nhan_id);
                return [
                    'label' => $item->so_van_don_noi_bo . ' - ' . $nguoiNhan->ten,
                    'value' => $item->id,
                ];
            });
    }
}
