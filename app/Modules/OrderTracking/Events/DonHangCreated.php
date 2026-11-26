<?php

namespace App\Modules\OrderTracking\Events;

use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Collection;

class DonHangCreated implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public DonHang $donHang,
        public Collection $relations
    )
    {
        //
    }
}
