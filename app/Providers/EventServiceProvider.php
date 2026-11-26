<?php

namespace App\Providers;

use App\Modules\Auth\Listeners\RegisterAuthAdminMenu;
use App\Modules\Auth\Listeners\UserEventSubscriber;
use App\Modules\Auth\Listeners\UserLoginListener;
use App\Modules\Cms\Listeners\RegisterPostMenu;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $events = $this->listen;

        foreach ($events as $event => $listeners) {
            foreach (array_unique($listeners, SORT_REGULAR) as $listener) {
                Event::listen($event, $listener);
            }
        }

        Event::subscribe(UserEventSubscriber::class);
    }
}
