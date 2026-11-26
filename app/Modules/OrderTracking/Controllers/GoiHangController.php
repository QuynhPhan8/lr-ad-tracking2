<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\GoiHang;
use App\Modules\OrderTracking\Services\DonHang\DonHangCommand;
use App\Modules\OrderTracking\Services\GoiHangService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GoiHangController extends Controller
{
    private $resourceName = 'gói hàng';
    private $routes = [
        'delete' => 'backend.GoiHang.delete',
    ];

    public function __construct(
       private GoiHangService $goiHangService,
       private DonHangCommand $donHangCommand,
    ) { }

    public function find(int $id)
    {
        $item = $this->goiHangService->findById($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'thu_tu'=>['nullable', 'numeric'],
        ]);
        $this->goiHangService->store($validated);

        return redirect()->route($this->routes['index'])
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item =GoiHang::find($id);

        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'thu_tu'=>['nullable', 'numeric'],
        ]);
        $this->goiHangService->update($item,$validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(Request $request, string $id)
    {
        $item =GoiHang::find($id);
        $donHang = DonHang::find($request->input('don_hang_id'));

        $this->goiHangService->delete($item);
        //$this->donHangCommand->updateGrossWeight($donHang);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }
}