<?php

namespace App\Modules\OrderTracking\Events;

use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

class DonHangDeleted implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(public DonHang $donHang)
    {
        //
    }
}
