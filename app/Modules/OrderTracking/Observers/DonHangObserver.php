<?php

namespace App\Modules\OrderTracking\Observers;

use App\Modules\OrderTracking\Models\DonHang;

class DonHangObserver
{
    /**
     * Handle the DonHang "created" event.
     */
    public function created(DonHang $donHang): void
    {
        $donHang->nguoiGui?->capNhatLoaiKhachHang();
    }

    /**
     * Handle the DonHang "updated" event.
     */
    public function updated(DonHang $donHang): void
    {
        //
    }

    /**
     * Handle the DonHang "deleted" event.
     */
    public function deleted(DonHang $donHang): void
    {
        //
    }

    /**
     * Handle the DonHang "restored" event.
     */
    public function restored(DonHang $donHang): void
    {
        //
    }

    /**
     * Handle the DonHang "force deleted" event.
     */
    public function forceDeleted(DonHang $donHang): void
    {
        //
    }
}
