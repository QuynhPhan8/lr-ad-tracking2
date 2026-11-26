<?php

namespace App\Modules\OrderTracking\Controllers\Photos;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\GoiHang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoiHangPhotosController extends Controller
{
    /**
     * Upload file cho gói hàng.
     */
    public function store(
        Request $request,
        DonHang $item,
        GoiHang $goiHang
    ): JsonResponse {
        // Đảm bảo gói hàng thuộc đúng đơn hàng
        abort_unless(
            $goiHang->order_id === $item->id,
            404
        );

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:10240',
            ],
        ]);

        $path = $goiHang->addMedia(
            'photos',
            $request->file('file'),
            "don-hangs/{$item->id}/goi-hangs/{$goiHang->id}"
        );

        return response()->json([
            'message' => __('File đã được tải lên'),
            'data' => [
                'path' => $path,
            ],
        ]);
    }

    /**
     * Xóa file của gói hàng.
     */
    public function destroy(
        Request $request,
        DonHang $item,
        GoiHang $goiHang
    ): JsonResponse {
        abort_unless(
            $goiHang->order_id === $item->id,
            404
        );

        $path = $request->input('path');

        abort_unless($path, 404);

        $goiHang->removeMedia(
            'photos',
            $path
        );

        return response()->json([
            'message' => __('File đã được xoá'),
        ]);
    }
}