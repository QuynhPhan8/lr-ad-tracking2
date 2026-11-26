<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Enums\PhuongThucVanChuyen;
use App\Modules\OrderTracking\Models\DichVu;
use App\Modules\OrderTracking\Services\DichVuService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DichVuController extends Controller
{
    private $resourceName = 'Dịch vụ';
    private $routes = [
        'index' => 'backend.dichvu.index',
        'find' => 'backend.dichvu.find',
        'store' => 'backend.dichvu.store',
        'update' => 'backend.dichvu.update',
        'delete' => 'backend.dichvu.delete',
    ];

    public function __construct(
       private DichVuService $dichVuService,
    ) { }

    public function index()
    {
        $list = $this->dichVuService->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên'))->sortable(),
            Column::make('chi_nhanh', __('Chi Nhánh')),
            Column::make('phuong_thuc_van_chuyen', __('Phương thức vận chuyển')),
            Column::make('gia_tri_tinh', __('Giá trị tính toán')),
        ];
        $phuongThuc = PhuongThucVanChuyen::options();

        return Inertia::render('Backend/Order/DichVuIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']));
            },
            'pageTitle' => __('Quản lý :name', [ "name" => __($this->resourceName) ]),
            'tableTitle' => __('Danh sách :name', [ "name" => __($this->resourceName) ]),
            'createTitle' => __('Thêm mới :name', [ "name" => __($this->resourceName) ]),
            'editTitle' => __('Chỉnh sửa :name', [ "name" => __($this->resourceName) ]),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
            'phuongThucs'=>$phuongThuc,
        ]);
    }

    public function find(int $id)
    {
        $item = $this->dichVuService->findById($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'chi_nhanh'=>['nullable', 'string'],
            'phuong_thuc_van_chuyen'=>['nullable', 'string'],
            'gia_tri_tinh'=>['nullable', 'integer'],
            'phanTrams' =>['nullable', 'array'],
        ]);
        $this->dichVuService->store($validated);

        return redirect()->route($this->routes['index'])
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item = DichVu::find($id);

        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'chi_nhanh'=>['nullable', 'string'],
            'phuong_thuc_van_chuyen'=>['nullable', 'string'],
            'gia_tri_tinh'=>['nullable', 'integer'],
            'phanTrams' =>['nullable', 'array'],
        ]);
        $this->dichVuService->update($item,$validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = DichVu::find($id);

        $this->dichVuService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }
}