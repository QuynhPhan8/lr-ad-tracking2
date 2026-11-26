<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\ChiPhiDanhMuc;
use App\Modules\OrderTracking\Models\ChiPhiHangMuc;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use App\Modules\OrderTracking\Services\ChiPhiDanhMucService;
use App\Modules\OrderTracking\Services\ChiPhiHangMucService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChiPhiHangMucController extends Controller
{
    private $resourceName = 'hạng mục chi phí';

    private $routes = [
        'index' => 'backend.chiphi.index',
        'find' => 'backend.chiphi.find',
        'store' => 'backend.chiphi.store',
        'update' => 'backend.chiphi.update',
        'delete' => 'backend.chiphi.delete',
    ];

    public function __construct(
        private ChiPhiHangMucService $chiPhiHangMucService,
        private ChiPhiDanhMucService $chiPhiDanhMucService,
    ) {}

    public function index()
    {

        $list = $this->chiPhiHangMucService->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên')),
            Column::make('danh_muc', __('Danh Mục Chi Phí')),
        ];

        $danhMucIds = $this->chiPhiDanhMucService->getAsOptions();

        return Inertia::render('Backend/Order/ChiPhi/ChiPhiHangMucIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']));
            },
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => __($this->resourceName)]),
            'createTitle' => __('Thêm mới :name', ['name' => __($this->resourceName)]),
            'editTitle' => __('Chỉnh sửa :name', ['name' => __($this->resourceName)]),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
            'danhMucIds' => $danhMucIds,
        ]);
    }

    public function find(int $id)
    {
        $item = $this->chiPhiHangMucService->findById($id);
        return response()->json($item);
    }

    public function getHangMuc(Request $request){
        $danh_muc_id = $request->input('danh_muc_id');
        
        $list = $this->chiPhiHangMucService->getHangMuc($danh_muc_id);
        return response()->json($list);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => ['required', 'string'],
            'danh_muc_id' => ['required', 'numeric'],
        ]);
        $this->chiPhiHangMucService->store($validated);

        return redirect()->route($this->routes['index'])
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item = ChiPhiHangMuc::find($id);

        $validated = $request->validate([
            'ten' => ['required', 'string'],
            'danh_muc_id' => ['required', 'numeric'],
        ]);

        $this->chiPhiHangMucService->update($item, $validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = ChiPhiHangMuc::find($id);

        $this->chiPhiHangMucService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }

    public function removeChiPhi(Request $request, ChiPhiPhieu $item)
    {
        $validated = $request->validate([
            'chi_phi_id' => ['required', 'numeric'],
        ]);

        $this->chiPhiHangMucService->removeChiPhi($item, $validated['chi_phi_id']);

        return redirect()->route('backend.phieuchiphi.edit',$item->id)
             ->flashDeleteSuccess(__('chi phí'));
    }
}
