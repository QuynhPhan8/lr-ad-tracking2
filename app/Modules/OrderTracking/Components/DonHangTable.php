<?php

namespace App\Modules\OrderTracking\Components;

use App\Modules\OrderTracking\Controllers\DonHang\CreateColumnsInDonHang;
use App\Modules\OrderTracking\Enums\LoaiKhachHang;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Enums\PhuongThucVanChuyen;
use App\Modules\OrderTracking\Services\DiaDiemService;
use App\Modules\OrderTracking\Services\DoiTacService;
use App\Modules\OrderTracking\Services\DonHang\DonHangQuery;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiQuery;
use App\Modules\OrderTracking\Services\TinhTrangDonService;
use App\Modules\TableView\Models\TableView;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\Footer;
use App\ViewModels\TableComponent\FooterRow;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class DonHangTable
{
    private array $request;

    public function __construct(
        private DonHangQuery $donHangQuery,
        private TinhTrangDonService $tinhTrangDonService,
        private DiaDiemService $diaDiemService,
        private ThongTinNguoiQuery $thongTinNguoiQuery,
        private DoiTacService $doiTacService,
        private CreateColumnsInDonHang $createColumnsInDonHang,
    ) {}

    public static function make(): self
    {
        return app()->make(self::class);
    }

    public function request(array $request)
    {
        $this->request = $request;
        return $this;
    }

    public function data()
    {
        $list = $this->donHangQuery->getList($this->request);

        $footer = $this->donHangQuery->getListStats($this->request);

        return TableData::make()
            ->setSort(Arr::get($this->request, 'sort'))
            ->setFilter(Arr::get($this->request, 'filter'))
            ->setSearch(Arr::get($this->request, 'search'))
            ->setList($list)
            ->setFooterData($footer);
    }

    public function options()
    {
        return TableOptions::make()
            ->searchPlaceholder(__('Tìm theo mã nội bộ'))
            ->setColumns($this->columns())
            ->setFilterColumns(3)
            ->setFilterForm($this->filterForm())
            ->hasSearch()
            ->setStickyHeader()
            ->footer($this->footer())
            ->showColumnsToggle('donhangs');
    }

    private function columns()
    {
        $user = Auth::user();
        $role = $user->getRolesKey();

        return $this->createColumnsInDonHang->createColumns($role);
    }

    private function filterForm()
    {
        $adminIds = $this->thongTinNguoiQuery->getAsOptions('admin');
        $khachHangIds = $this->thongTinNguoiQuery->getAsOptions('khachHang');
        $diaDiems = $this->diaDiemService->getAsOptions();
        $tinhTrangs = $this->tinhTrangDonService->getAsOptions();
        $doiTacs = $this->doiTacService->getAsOptions();
        $loaiKH = LoaiKhachHang::options();
        $loaiDV = PhuongThucVanChuyen::options();
        $publishedMonths = $this->donHangQuery->getPublishedMonths();
        $nguon = NguonThongTin::options();

        $user = Auth::user();
        $role = $user->getRolesKey();

        if ($role == 'dai-ly') {
            return collect()
                ->concat([
                    FilterItem::make('select', 'month')->label(__('Tháng'))
                        ->options($publishedMonths)
                        ->placeholderAsLabel(),
                    FilterItem::make('date', 'ngay')->label(__('Ngày'))
                        ->placeholderAsLabel(),
                    FilterItem::make('date', 'ngaybatdau')->label(__('Ngày bắt đầu'))
                        ->placeholderAsLabel(),
                    FilterItem::make('date', 'ngayketthuc')->label(__('Ngày kết thúc'))
                        ->placeholderAsLabel(),
                    FilterItem::make('select', 'diadiem')->label(__('Địa điểm đến'))
                        ->options($diaDiems)
                        ->placeholderAsLabel(),
                    FilterItem::make('select', 'nguon')->label(__('Nguồn khách hàng'))
                        ->options($nguon)
                        ->placeholderAsLabel(),
                    FilterItem::make('select2', 'nguoinhan')->label(__('Người Nhận Hàng'))
                        ->options($khachHangIds)
                        ->placeholderAsLabel(),
                    FilterItem::make('checkbox', 'khachChuaThanhToan')->label(__('Khách chưa TT')),
                    FilterItem::make('checkbox', 'khachChuaNhanHang')->label(__('Khách chưa nhận hàng')),
                ])
                ->all();
        }

        return collect()
            ->concat([
                FilterItem::make('select', 'month')->label(__('Tháng'))
                    ->options($publishedMonths)
                    ->placeholderAsLabel(),
                FilterItem::make('date', 'ngay')->label(__('Ngày'))
                    ->placeholderAsLabel(),
                FilterItem::make('date', 'ngaybatdau')->label(__('Ngày bắt đầu'))
                    ->placeholderAsLabel(),
                FilterItem::make('date', 'ngayketthuc')->label(__('Ngày kết thúc'))
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'tinhtrang')->label(__('Tình trạng hiện tại'))
                    ->options($tinhTrangs)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'diadiem')->label(__('Địa điểm đến'))
                    ->options($diaDiems)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'doitac')->label(__('Đối Tác'))
                    ->options($doiTacs)
                    ->placeholderAsLabel(),
                FilterItem::make('select2', 'nguoiban')->label(__('Người Bán Hàng'))
                    ->options($adminIds)
                    ->placeholderAsLabel(),
                FilterItem::make('select2', 'nguoigui')->label(__('Người Gửi Hàng'))
                    ->options($khachHangIds)
                    ->placeholderAsLabel(),
                FilterItem::make('select2', 'nguoinhan')->label(__('Người Nhận Hàng'))
                    ->options($khachHangIds)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'loaikhachhang')->label(__('Loại khách hàng'))
                    ->options($loaiKH)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'loaidichvu')->label(__('Loại dịch vụ'))
                    ->options($loaiDV)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'khachChuaThanhToan')->label(__('Khách TT'))
                    ->options([
                        [
                            'label' => 'Đã thanh toán',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Chưa thanh toán',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'khachChuaNhanHang')->label(__('Giao hàng'))
                    ->options([
                        [
                            'label' => 'Đã nhận hàng',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Chưa nhận hàng',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'daThanhToanDaiLy')->label(__('Thanh toán đối tác'))
                    ->options([
                        [
                            'label' => 'Đã thanh toán',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Chưa thanh toán',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'cuocdaily')->label(__('Cước đại lý'))
                    ->options([
                        [
                            'label' => 'Có cước đại lý',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Không có (chưa nhập tiền)',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'loinhuan')->label(__('Lợi nhuận'))
                    ->options([
                        [
                            'label' => 'Có lợi nhuận',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Không có',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'phuthu')->label(__('Phụ thu'))
                    ->options([
                        [
                            'label' => 'Có phụ thu',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Không có',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'canxuatdon')->label(__('VAT'))
                    ->options([
                        [
                            'label' => 'Xuất VAT',
                            'value' => 1,
                        ],
                        [
                            'label' => 'Không có',
                            'value' => 0,
                        ],
                    ])
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'nguon')->label(__('Nguồn khách hàng'))
                        ->options($nguon)
                        ->placeholderAsLabel(),
            ])
            
            ->all();
    }

    private function views()
    {
        $routeIndex = 'backend.donhang.index';
        $routeView = 'backend.donhang.view';

        return [
            TableView::makeViewAll()->url(route($routeIndex)),

            TableView::makeViewTrash()->url(route($routeView, ['name' => 'trash', 'trash' => true])),
        ];
    }

    private function footer()
    {
        return Footer::make()
            ->labelColspan(5) // không tác dụng trong TH có sticky
            ->labelSticky()
            ->labelClass('font-bold')
            ->cellClass('font-bold')
            ->rows([
                FooterRow::make('sum', __('Tổng cộng')),
                // FooterRow::make('avg', __('Trung bình')),
                // FooterRow::make('max', __('Lớn nhất')),
                // FooterRow::make('min', __('Nhỏ nhất')),
            ]);
    }
}
