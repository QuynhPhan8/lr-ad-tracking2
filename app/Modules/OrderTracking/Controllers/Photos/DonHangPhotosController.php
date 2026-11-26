<?php

namespace App\Modules\OrderTracking\Controllers\Photos;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonHangPhotosController extends Controller
{
    /**
     * Upload file cho đơn hàng.
     *
     * collection:
     * - sender
     * - vat
     * - document
     */
    public function store(
        Request $request,
        DonHang $item,
        string $collection
    ): JsonResponse {
        $columns = [
            'sender' => 'sender_photos',
            'vat' => 'vat_photos',
            'document' => 'document_photos',
        ];
       
        abort_unless(
            isset($columns[$collection]),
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

        $column = $columns[$collection];

        $path = $item->addMedia(
            $column,
            $request->file('file'),
            "don-hangs/{$item->id}/{$collection}"
        );

        return response()->json([
            'message' => __('File đã được tải lên'),
            'data' => [
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
            ],
        ]);
    }

    /**
     * Xóa file của đơn hàng.
     */
    public function destroy(
        Request $request,
        DonHang $item,
        string $collection
    ): JsonResponse {
        $columns = [
            'sender' => 'sender_photos',
            'vat' => 'vat_photos',
            'document' => 'document_photos',
        ];

        abort_unless(
            isset($columns[$collection]),
            404
        );

        $path = $request->input('path');

        abort_unless($path, 404);

        $item->removeMedia(
            $columns[$collection],
            $path
        );

        return response()->json([
            'message' => __('File đã được xoá'),
        ]);
    }
}
