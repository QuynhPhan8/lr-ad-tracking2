<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Enums\LoaiKhachHang;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Models\DiaDiem;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use App\Modules\OrderTracking\Requests\KhachHangRequest;
use App\Modules\OrderTracking\Services\DiaDiemService;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiCommand;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiQuery;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class ThongTinNguoiController extends Controller
{
    private $resourceName = 'thông tin cá nhân';

    private $routes = [
        'indexAdmin' => 'backend.thongtinnguoi.indexAdmin',
        'indexKhachHang' => 'backend.thongtinnguoi.indexKhachHang',
        'indexKhachHangDaiLy' => 'backend.thongtinnguoi.indexKhachHangDaiLy',
        'find' => 'backend.thongtinnguoi.find',
        'store' => 'backend.thongtinnguoi.store',
        'update' => 'backend.thongtinnguoi.update',
        'delete' => 'backend.thongtinnguoi.delete',
        'searchKH' => 'backend.thongtinnguoi.searchKH',
    ];

    public function __construct(
        private ThongTinNguoiQuery $thongTinNguoiQuery,
        private ThongTinNguoiCommand $thongTinNguoiCommand,
        private DiaDiemService $diaDiemService,
    ) {}

    public function indexAdmin()
    {
        Gate::authorize('viewNhanVien', ThongTinNguoi::class);
        $list = $this->thongTinNguoiQuery->getListAdmin();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên'))->sortable(),
            Column::make('so_dien_thoai', __('Số điện thoại')),
        ];
        $admin = new ThongTinNguoi();

        return Inertia::render('Backend/Order/AdminIndex', [
            'admin' => $admin->toFromDataAdmin(),
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['indexAdmin']));
            },
            'pageTitle' => __('Quản lý :name', ['name' => __('Thông tin nhân viên')]),
            'tableTitle' => __('Danh sách :name', ['name' => __('Thông tin nhân viên')]),
            'createTitle' => __('Thêm mới :name', ['name' => __('Thông tin nhân viên')]),
            'editTitle' => __('Chỉnh sửa :name', ['name' => __('Thông tin nhân viên')]),
            'resourceName' => __('Thông tin nhân viên'),
            'routes' => $this->routes,
        ]);
    }

    public function indexKhachHang(Request $request)
    {
        Gate::authorize('viewKhachHang', ThongTinNguoi::class);
        $validated = $request->validate([
            'search' => ['string'],
            'sort' => ['string'],
            'filter.loaikhachhang' => ['string'],
            'filter.nguon' => ['string'],
            'filter.sodienthoai' => ['string'],
            'filter.nguoigui' => ['string'],
            'filter.nguoinhan' => ['string'],
        ]);

        $loaiKH = LoaiKhachHang::options();
        $nguon = NguonThongTin::options();
        $list = $this->thongTinNguoiQuery->getListKhachHang($validated);

        $tableData = TableData::make()
            ->setSort(Arr::get($request, 'sort'))
            ->setFilter(Arr::get($request, 'filter'))
            ->setSearch(Arr::get($request, 'search'))
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable()->width('80px')->sticky(),
            Column::make('ten', __('Tên'))->sticky(),
            Column::make('so_dien_thoai', __('Số điện thoại')),
            Column::make('dia_chi', __('Địa chỉ')),
            Column::make('loai_khach_hang', __('Loại KH')),
            Column::make('nguon_khach_hang', __('Nguồn KH')),
            Column::make('nguoi_nhan', __('Người nhận'))->type('boolean'),
            Column::make('nguoi_gui', __('Người gửi'))->type('boolean'),
        ];

        $khachHang = new ThongTinNguoi();
        $diaDiemIds = $this->diaDiemService->getAsOptions();
        $role = Auth::user()->getRolesKey();

        return Inertia::render('Backend/Order/KhachHangIndex', [
            'khachHang' => $khachHang->toFromDataKhachHang(),
            'loaiKH' => $loaiKH,
            'nguon' => $nguon,
            'diaDiemIds' => $diaDiemIds,
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->searchPlaceholder(__('Tìm theo ID, tên khách hàng, địa chỉ'))
                    ->hasSearch()
                    ->setStickyHeader()
                    ->setColumns($columns)
                    ->setFilterForm($this->makeFilterForm())
                    ->setPageUrl(route($this->routes['indexKhachHang']));
            },
            'pageTitle' => __('Quản lý :name', ['name' => __('thông tin khách hàng')]),
            'tableTitle' => __('Danh sách :name', ['name' => __('thông tin khách hàng')]),
            'createTitle' => __('Thêm mới :name', ['name' => __('thông tin khách hàng')]),
            'editTitle' => __('Chỉnh sửa :name', ['name' => __('thông tin khách hàng')]),
            'resourceName' => __('thông tin khách hàng'),
            'routes' => $this->routes,
            'role' => $role,
        ]);
    }

    public function indexKhachHangDaiLy(Request $request)
    {
        Gate::authorize('viewKhachHangDaiLy', ThongTinNguoi::class);
        $validated = $request->validate([
            'search' => ['string'],
            'sort' => ['string'],
            'filter.loaikhachhang' => ['string'],
            'filter.sodienthoai' => ['string'],
            'filter.nguoigui' => ['string'],
            'filter.nguoinhan' => ['string'],
        ]);

        $loaiKH = LoaiKhachHang::options();
        $nguon = NguonThongTin::options();
        $dai_ly_id = auth()->user()->id;
        $list = $this->thongTinNguoiQuery->getListKhachHangDaiLy($validated, $dai_ly_id);

        $tableData = TableData::make()
            ->setSort(Arr::get($request, 'sort'))
            ->setFilter(Arr::get($request, 'filter'))
            ->setSearch(Arr::get($request, 'search'))
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable()->width('80px')->sticky(),
            Column::make('ten', __('Tên'))->sticky(),
            Column::make('so_dien_thoai', __('Số điện thoại')),
            Column::make('dia_chi', __('Địa chỉ')),
            Column::make('loai_khach_hang', __('Loại KH')),
            Column::make('nguon_khach_hang', __('Nguồn KH')),
            Column::make('nguoi_nhan', __('Người nhận'))->type('boolean'),
            Column::make('nguoi_gui', __('Người gửi'))->type('boolean'),
        ];

        $khachHang = new ThongTinNguoi();
        $diaDiemIds = $this->diaDiemService->getAsOptions();
        $role = Auth::user()->getRolesKey();

        return Inertia::render('Backend/Order/KhachHangDaiLyIndex', [
            'khachHang' => $khachHang->toFromDataKhachHang(),
            'loaiKH' => $loaiKH,
            'nguonKH' => $nguon,
            'diaDiemIds' => $diaDiemIds,
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->searchPlaceholder(__('Tìm tên khách hàng'))
                    ->hasSearch()
                    ->setStickyHeader()
                    ->setColumns($columns)
                    ->setFilterForm($this->makeFilterForm())
                    ->setPageUrl(route($this->routes['indexKhachHang']));
            },
            'pageTitle' => __('Quản lý :name', ['name' => __('thông tin khách hàng')]),
            'tableTitle' => __('Danh sách :name', ['name' => __('thông tin khách hàng')]),
            'createTitle' => __('Thêm mới :name', ['name' => __('thông tin khách hàng')]),
            'editTitle' => __('Chỉnh sửa :name', ['name' => __('thông tin khách hàng')]),
            'resourceName' => __('thông tin khách hàng'),
            'routes' => $this->routes,
            'role' => $role,
        ]);
    }

    private function makeFilterForm()
    {
        $loaiKH = LoaiKhachHang::options();
        $nguon = NguonThongTin::options();

        return [
            FilterItem::make('text', 'sodienthoai')->label(__('Số điện thoại')),
            FilterItem::make('select', 'loaikhachhang')->label(__('Loại khách hàng'))
                ->options($loaiKH)
                ->placeholderAsLabel(),
            FilterItem::make('select', 'nguon')->label(__('Nguồn khách hàng'))
                ->options($nguon)
                ->placeholderAsLabel(),
            FilterItem::make('checkbox', 'nguoigui')->label(__('Người gửi')),
            FilterItem::make('checkbox', 'nguoinhan')->label(__('Người nhận')),
        ];
    }

    public function find(int $id)
    {
        $item = $this->thongTinNguoiQuery->findById($id);
        return response()->json($item);
    }

    public function findInDonHang(int $id)
    {
        $item = $this->thongTinNguoiQuery->findInDonHang($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $type = $request->input('type');
        $this->thongTinNguoiCommand->store($request->all());
        $role = Auth::user()->getRolesKey();
        if ($role == 'dai-ly') {
            $routes = $this->routes['indexKhachHangDaiLy'];
        } elseif ($type == 'admin') {
            $routes = $this->routes['indexAdmin'];
        } else {
            $routes = $this->routes['indexKhachHang'];
        }
        return redirect()->route($routes)
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, ThongTinNguoi $item)
    {
        // Gate::authorize('update', $item);
        // if (Gate::denies('update', $item)) {
        //     return redirect()->route($this->routes['indexKhachHang'])
        //     ->flashError('Bạn chỉ có thể chỉnh sửa trong vòng 24 giờ.');
        // }
        $this->thongTinNguoiCommand->update($item, $request->all());

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = ThongTinNguoi::find($id);
        // Gate::authorize('delete',$item);
        // if (Gate::denies('delete')) {
        //     return redirect()->route($this->routes['indexKhachHang'])
        //     ->flashError('Bạn chỉ có thể xóa trong vòng 24 giờ.');
        // }

        $this->thongTinNguoiCommand->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }

    public function storeInDonHang(KhachHangRequest $request)
    {
        $item = $this->thongTinNguoiCommand->store($request->validated());
        return response()->json([
            ...$item->toArray(),
            'phone' => $item->phone,
            'quoc_gia' => DiaDiem::find($item->dia_diem_id)->ten,
        ]);
    }

    public function search(Request $request)
    {
        $search = trim($request->input('search', ''));

        if ($search === '') {
            return response()->json([
                'data' => [],
            ]);
        }

        /*
        * Tách dữ liệu theo dấu "-"
        */
        $parts = array_values(array_filter(
            array_map('trim', explode('-', $search)),
            fn ($part) => $part !== ''
        ));

        $idSearch = null;
        $tenSearch = null;
        $phoneSearch = null;

        /*
        * Phân loại từng phần:
        *
        * - Phần đầu tiên là số => ID
        * - Phần số phía sau => SĐT
        * - Phần có chữ => Tên
        */
        foreach ($parts as $index => $part) {
            if (preg_match('/[^\d\s]/u', $part)) {
                $tenSearch = $part;
                continue;
            }

            if (ctype_digit($part)) {
                if ($index === 0) {
                    $idSearch = (int) $part;
                } else {
                    $phoneSearch = $part;
                }
            }
        }

        $onlyNumber = count($parts) === 1 && ctype_digit($parts[0]);

        $khachHangs = ThongTinNguoi::query()
            ->with('diaDiem')

            ->where(function ($query) use ($idSearch, $tenSearch, $phoneSearch, $parts, $onlyNumber) {
                if ($onlyNumber) {
                    $number = $parts[0];

                    $query->where(function ($q) use ($number) {
                        $q->where('id', (int) $number)
                            ->orWhere('so_dien_thoai', 'like', "%{$number}%");
                    });

                    return;
                }
                /*
                * Có nhiều phần hoặc có tên
                */
                if ($idSearch !== null) {
                    $query->where('id', $idSearch);
                }

                if ($tenSearch !== null) {
                    $query->where('ten', 'like', "%{$tenSearch}%");
                }

                if ($phoneSearch !== null) {
                    $query->where('so_dien_thoai', 'like', "%{$phoneSearch}%");
                }
            })
            /*
            * Thứ tự ưu tiên:
            *
            * 1. ID chính xác
            * 2. SĐT
            * 3. Tên
            */
            ->when(
                $idSearch !== null,
                function ($query) use ($idSearch) {
                    $query->orderByRaw(
                        'CASE WHEN id = ? THEN 1 ELSE 2 END',
                        [$idSearch]
                    );
                }
            )
            ->orderBy('id')
            ->limit(20)
            ->get();

        return response()->json([
            'data' => $khachHangs->map(function ($item) {
                return [
                    'value' => $item->id,
                    'label' => "{$item->id} - {$item->ten} - {$item->so_dien_thoai}",
                    'id' => $item->id,
                    'ten' => $item->ten,
                    'phone' => $item->phone,
                    'so_dien_thoai' => $item->so_dien_thoai,
                    'dia_chi' => $item->dia_chi ?? null,
                    'state' => $item->state ?? null,
                    'post_code' => $item->post_code ?? null,
                    'quoc_gia' => $item->diaDiem?->ten,
                    'loai_khach_hang_label' => $item->loai_khach_hang ? $item->loai_khach_hang->getLabel() : '',
                    'loai_khach_hang' => $item->loai_khach_hang ? $item->loai_khach_hang : '',
                    'nguon_khach_hang' => $item->nguon_khach_hang ? $item->nguon_khach_hang : '',
                ];
            }),
        ]);
    }

    public function searchByDaiLyId(Request $request, $daiLyId)
    {
        $search = trim($request->input('search', ''));

        if ($search === '') {
            return response()->json([
                'data' => [],
            ]);
        }

        /*
        * Tách dữ liệu theo dấu "-"
        */
        $parts = array_values(array_filter(
            array_map('trim', explode('-', $search)),
            fn ($part) => $part !== ''
        ));

        $idSearch = null;
        $tenSearch = null;
        $phoneSearch = null;

        /*
        * Phân loại từng phần:
        *
        * - Phần đầu tiên là số => ID
        * - Phần số phía sau => SĐT
        * - Phần có chữ => Tên
        */
        foreach ($parts as $index => $part) {
            if (preg_match('/[^\d\s]/u', $part)) {
                $tenSearch = $part;
                continue;
            }

            if (ctype_digit($part)) {
                if ($index === 0) {
                    $idSearch = (int) $part;
                } else {
                    $phoneSearch = $part;
                }
            }
        }

        $onlyNumber = count($parts) === 1 && ctype_digit($parts[0]);

        $khachHangs = ThongTinNguoi::query()
            ->with('diaDiem')
            ->where('created_by', '=', $daiLyId)
            ->where(function ($query) use ($idSearch, $tenSearch, $phoneSearch, $parts, $onlyNumber) {
                if ($onlyNumber) {
                    $number = $parts[0];

                    $query->where(function ($q) use ($number) {
                        $q->where('id', (int) $number)
                            ->orWhere('so_dien_thoai', 'like', "%{$number}%");
                    });

                    return;
                }
                /*
                * Có nhiều phần hoặc có tên
                */
                if ($idSearch !== null) {
                    $query->where('id', $idSearch);
                }

                if ($tenSearch !== null) {
                    $query->where('ten', 'like', "%{$tenSearch}%");
                }

                if ($phoneSearch !== null) {
                    $query->where('so_dien_thoai', 'like', "%{$phoneSearch}%");
                }
            })
            /*
            * Thứ tự ưu tiên:
            *
            * 1. ID chính xác
            * 2. SĐT
            * 3. Tên
            */
            ->when(
                $idSearch !== null,
                function ($query) use ($idSearch) {
                    $query->orderByRaw(
                        'CASE WHEN id = ? THEN 1 ELSE 2 END',
                        [$idSearch]
                    );
                }
            )
            ->orderBy('id')
            ->limit(20)
            ->get();

        return response()->json([
            'data' => $khachHangs->map(function ($item) {
                return [
                    'value' => $item->id,
                    'label' => "{$item->id} - {$item->ten} - {$item->so_dien_thoai}",
                    'id' => $item->id,
                    'ten' => $item->ten,
                    'phone' => $item->phone,
                    'so_dien_thoai' => $item->so_dien_thoai,
                    'dia_chi' => $item->dia_chi ?? null,
                    'state' => $item->state ?? null,
                    'post_code' => $item->post_code ?? null,
                    'quoc_gia' => $item->diaDiem?->ten,
                    'loai_khach_hang_label' => $item->loai_khach_hang ? $item->loai_khach_hang->getLabel() : '',
                    'loai_khach_hang' => $item->loai_khach_hang ? $item->loai_khach_hang : '',
                    'nguon_khach_hang' => $item->nguon_khach_hang ? $item->nguon_khach_hang : '',
                ];
            }),
        ]);
    }
}
