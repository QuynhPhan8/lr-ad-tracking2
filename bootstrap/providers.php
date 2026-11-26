<?php

use App\Modules\Auth\AuthModuleServiceProvider;
use App\Modules\Cms\CmsServiceProvider;
use App\Modules\OrderTracking\OrderTrackingServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\LadderServiceProvider::class,
    App\Providers\PolicyServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\EventServiceProvider::class,
    App\Providers\MacroServiceProvider::class,
    App\Providers\PolicyServiceProvider::class,

    AuthModuleServiceProvider::class,
   // CmsServiceProvider::class,
    OrderTrackingServiceProvider::class,
];
