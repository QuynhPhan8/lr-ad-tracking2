<?php
namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Services\LichSuDonHangService;
use App\Modules\OrderTracking\Services\TinhTrangDonService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LichSuDonHangController extends Controller
{
    public function __construct(
        private TinhTrangDonService $tinhTrangDonService,
        private LichSuDonHangService $lichSuDonHangService,
    ) { }

    public function create(Request $request)
    {
        $tinhTrangs = $this->tinhTrangDonService->getAsOptions();

        return response()->json([
            'tinhTrangs' => $tinhTrangs,
        ]);
    }

    public function store(Request $request, DonHang $item)
    {
        $validated = $request->validate([
            'don_hang_id' => ['required', 'numeric'],
            'tinh_trang_id' => ['required', 'numeric'],
            'thoi_gian_van_chuyen'=>['nullable','date'],
            'thong_tin' => ['nullable', 'string'],
            'ghi_chu' => ['nullable', 'string'],
        ]);

        $this->lichSuDonHangService->addTinhTrang($item, $validated);

        return redirect()->back()
            ->flashSuccess(__('Thêm tình trạng thành công'));
    }
    public function update(Request $request, DonHang $item)
    {
        $validated = $request->validate([
           'don_hang_id' => ['required', 'numeric'],
            'tinh_trang_id' => ['required', 'numeric'],
            'thoi_gian_van_chuyen'=>['nullable','date'],
            'thong_tin' => ['nullable', 'string'],
            'ghi_chu' => ['nullable', 'string'],
        ]);

        $this->lichSuDonHangService->updateTinhTrang($item, $validated);

        return redirect()->back()
            ->flashSuccess(__('Cập nhật tình trạng thành công'));
    }

    public function delete(Request $request, DonHang $item)
    {
        $validated = $request->validate([
            'tinh_trang_id' => ['required', 'numeric'],
        ]);

        $this->lichSuDonHangService->removeTinhTrang($item, $validated['tinh_trang_id']);

        return redirect()->route('backend.donhang.edit',$item->id)
             ->flashDeleteSuccess(__('tình trạng'));
    }

    
}