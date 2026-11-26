<?php

namespace App\Modules\Auth;

use App\Modules\Auth\Models\User;
use App\Modules\Menu\Models\AppMenuItem;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use TorMorten\Eventy\Facades\Eventy;

class AuthModuleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Eventy::addAction('register_admin_menu', function($menu) {
            $menu->addItems([
                AppMenuItem::make(__('Tài khoản'))
                    ->url(route('admin.users.index'))
                    ->icon('bi bi-people-fill')
                    ->permissions([ 'auth.users.view' ])
            ]);
        }, 20, 1);
    }
}
