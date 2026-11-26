<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\MatHang;
use App\Modules\OrderTracking\Services\MatHangService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MatHangController extends Controller
{
    private $resourceName = 'Mặt hàng';
    private $routes = [
        'index' => 'backend.mathang.index',
        'find' => 'backend.mathang.find',
        'store' => 'backend.mathang.store',
        'update' => 'backend.mathang.update',
        'delete' => 'backend.mathang.delete',
    ];

    public function __construct(
       private MatHangService $matHangService,
    ) { }

    public function index()
    {
        $list = $this->matHangService->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID'),
            Column::make('ten', __('Tên')),
            Column::make('active', __('Hoạt động'))->type('boolean'),
        ];


        return Inertia::render('Backend/Order/MatHangIndex', [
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
        ]);
    }

    public function find(int $id)
    {
        $item = $this->matHangService->findById($id);
        return response()->json($item);
    }

    public function storeInDonHang(Request $request)
    {
        $validated = $request->validate([
            'ten'=>['required', 'string'],
        ]);
        $item = $this->matHangService->store($validated);

        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten'=>['required', 'string'],
        ]);

         $this->matHangService->store($validated);

        return redirect()->back()
        ->flashSuccess(__('Thêm mặt hàng thành công'));
    }

    public function update(Request $request, string $id)
    {
        $item = MatHang::find($id);

        $validated = $request->validate([
            'ten'=>['required', 'string'],
        ]);
        $this->matHangService->update($item,$validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = MatHang::find($id);

        $this->matHangService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }

    public function deleteMatHang(Request $request, DonHang $item)
    {
        $validated = $request->validate([
            'mat_hang_id' => ['required', 'numeric'],
        ]);

        $this->matHangService->removeMatHang($item, $validated['mat_hang_id']);

        return redirect()->route('backend.donhang.edit',$item->id)
             ->flashDeleteSuccess(__('mặt hàng'));
    }

    public function activeMatHang(Request $request)
    {
        $matHang = MatHang::findOrFail($request->input('id'));
        $matHang->activate();

        return $this->respondWithSuccess([
            'message' => __('admin.alert.update_successfully', ['name' => __('mặt hàng')]),
        ]);
    }

    public function deactiveMatHang($id)
    {
        $matHang = MatHang::findOrFail($id);
        $matHang->deactivate();

        return $this->respondWithSuccess([
            'message' => __('admin.alert.update_successfully', ['name' => __('mặt hàng')]),
        ]);
    }
}