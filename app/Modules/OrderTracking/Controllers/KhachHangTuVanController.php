<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Services\UserQuery;
use App\Modules\OrderTracking\Enums\DiaChiTuVan;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Enums\PhuongThucVanChuyen;
use App\Modules\OrderTracking\Enums\TinhTrangTuVan;
use App\Modules\OrderTracking\Models\KhachHangTuVan;
use App\Modules\OrderTracking\Services\KhachHangTuVanService;
use App\Modules\OrderTracking\Services\QuocGiaService;
use App\Rules\TimePeriod;
use App\ViewModels\Components\BreadcrumbItem;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;

class KhachHangTuVanController extends Controller
{
    private $resourceName = 'liên hệ';

    private $routes = [
        'index' => 'backend.khachhangtuvan.index',
        'find' => 'backend.khachhangtuvan.find',
        'create' => 'backend.khachhangtuvan.create',
        'edit' => 'backend.khachhangtuvan.edit',
        'store' => 'backend.khachhangtuvan.store',
        'update' => 'backend.khachhangtuvan.update',
        'delete' => 'backend.khachhangtuvan.delete',
    ];

    public function __construct(
        private KhachHangTuVanService $khachHangTuVanService,
        private UserQuery $userQuery,
        private QuocGiaService $quocGiaService,
    ) {}

    public function index(Request $request)
    {
        $validated = $request->validate([
            'filter.user' => ['numeric', 'integer'],
            'filter.nguon' => ['string'],
            'filter.status' => ['string'],
            'filter.month' => [new TimePeriod()],
        ]);

        $list = $this->khachHangTuVanService->getList($validated);

        $tableData = TableData::make()
            ->setFilter(Arr::get($request, 'filter'))
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên liên hệ')),
            Column::make('ngay_tiep_nhan', 'ngày tiếp nhận'),
            Column::make('creator_name', 'người tạo'),
            Column::make('so_dien_thoai', __('Số điện thoại')),
            Column::make('nguon_lien_lac', __('Nguồn liên lạc')),
            Column::make('quoc_gia', __('Quốc gia')),
            Column::make('tinh_trang', __('Tình trạng')),
            Column::make('ghi_chu', __('Ghi chú')),
            Column::make('updated_at', 'ngày cập nhật'),
        ];
        return Inertia::render('Backend/Order/KhachHangTuVan/KhachHangTuVanIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setFilterForm($this->makeFilterForm())
                    ->setStickyHeader()
                    ->setPageUrl(route($this->routes['index']));
            },
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => __($this->resourceName)]),
            'breadcrumb' => $this->makeBreadcrumb(),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
        ]);
    }

    private function makeFilterForm()
    {
        $users = $this->userQuery->getAsOptions();
        $nguon = NguonThongTin::options();
        $tinhTrang = TinhTrangTuVan::options();
        $publishedMonths = $this->khachHangTuVanService->getPublishedMonths();
        return collect()
            ->concat([
                FilterItem::make('select', 'month')->label(__('Tháng'))
                    ->options($publishedMonths)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'user')->label(__('Người tạo liên hệ'))
                    ->options($users)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'nguon')->label(__('Nguồn liên lạc'))
                    ->options($nguon)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'status')->label(__('Tình trạng tư vấn'))
                    ->options($tinhTrang)
                    ->placeholderAsLabel(),
            ])
            ->all();
    }

    public function find(int $id)
    {
        $item = $this->khachHangTuVanService->findById($id);
        return response()->json($item);
    }

    public function create()
    {
        return $this->renderFormPage(new KhachHangTuVan());
    }

    public function edit(KhachHangTuVan $item)
    {
        return $this->renderFormPage($item);
    }

    private function renderFormPage(KhachHangTuVan $item)
    {
        $diaChi = DiaChiTuVan::options();
        $nguonTruyCap = NguonThongTin::options();
        $tinhTrang = TinhTrangTuVan::options();
        $phuongThuc = PhuongThucVanChuyen::options();
        $quocGia =$this->quocGiaService->getAsOptions();
        // dd($phuongThuc);
        $pageTitle = $item->id
        ? $item->ten
        : __('Thêm mới :name', ['name' => __($this->resourceName)]);

        return Inertia::render('Backend/Order/KhachHangTuVan/KhachHangTuVanForm', [
            'khachHang' => $item->toFormData(),
            'diaChi' => $diaChi,
            'phuongThuc' => $phuongThuc,
            'nguon' => $nguonTruyCap,
            'tinhTrang' => $tinhTrang,
            'quocGia' => $quocGia,
            'pageTitle' => $pageTitle,
            'formTitle' => __('Thông tin liên hệ'),
            'breadcrumb' => $this->makeBreadcrumb(),
            'routes' => $this->routes,
            'resourceName' => __($this->resourceName),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ngay_tiep_nhan' => ['required', 'date'],
            'ten' => ['required', 'string'],
            'link_fb' => ['nullable', 'string'],
            'so_dien_thoai' => ['nullable', 'string'],
            'nguon_lien_lac' => ['nullable', 'string'],
            'dia_chi' => ['nullable', 'string'],
            'phuong_thuc_van_chuyen' => ['nullable', 'string'],
            'tinh_trang' => ['nullable', 'string'],
            'quoc_gia_id' => ['nullable', 'numeric'],
            'ghi_chu' => ['nullable', 'string'],
        ]);
        // dd($validated);
        $item = $this->khachHangTuVanService->store($validated);

        return redirect()->route($this->routes['edit'], $item->id)
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item = KhachHangTuVan::find($id);

        $validated = $request->validate([
            'ngay_tiep_nhan' => ['required', 'date'],
            'ten' => ['required', 'string'],
            'link_fb' => ['nullable', 'string'],
            'so_dien_thoai' => ['nullable', 'string'],
            'nguon_lien_lac' => ['nullable', 'string'],
            'dia_chi' => ['nullable', 'string'],
            'phuong_thuc_van_chuyen' => ['nullable', 'string'],
            'tinh_trang' => ['nullable', 'string'],
            'quoc_gia_id' => ['nullable', 'numeric'],
            'ghi_chu' => ['nullable', 'string'],
        ]);

        $this->khachHangTuVanService->update($item, $validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function quick_update(Request $request, KhachHangTuVan $item)
    {
        $this->khachHangTuVanService->quickUpdated($item, $request->all());

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = KhachHangTuVan::find($id);

        $this->khachHangTuVanService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }

    private function makeBreadcrumb(?KhachHangTuVan $item = null)
    {
        return collect([new BreadcrumbItem(__('khách hàng tư vấn'), route('backend.khachhangtuvan.index'))])
            ->when(
                $item?->id,
                fn ($collection) => $collection->push(new BreadcrumbItem($item->so_van_don_noi_bo))
            );
    }
}
