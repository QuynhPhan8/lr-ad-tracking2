<?php

namespace App\Http\Middleware;

use App\Modules\Menu\Models\AppMenuCollection;
use App\Modules\Menu\Models\AppMenuItem;
use Closure;
use TorMorten\Eventy\Facades\Eventy;

class RegisterAppMenu
{
    public function handle($request, Closure $next)
    {
        if (request()->is(['admin', 'admin/*'])) {
            $this->registerAdminMenu();
        } elseif (request()->is(['cms', 'cms/*'])) {
            $this->registerBackendMenu();
        } else {
            $this->registerFrontendMenu();
        }

        return $next($request);
    }

    private function registerAdminMenu()
    {
        $menu = AppMenuCollection::add('admin')
            ->addItems([
                //AppMenuItem::make(__('menu.dashboard'), route('admin.index')),
                AppMenuItem::make(__('Cấu hình'), route('admin.index')),
            ]);

        Eventy::action('register_admin_menu', $menu);

        $menu->addItems([
            AppMenuItem::make(__('menu.log_viewer'))
                ->nolink()
                ->icon('bi bi-journal-code')
                ->permissions([ 'system.view_log' ])
                ->order(50)
                ->addItems([
                    AppMenuItem::make(__('menu.system_log'), route('log-viewer.index'))->native(),
                    AppMenuItem::make(__('menu.activity_log'), route('admin.activity-log.index'))
                ]),
        ]);
    }

    private function registerBackendMenu()
    {
        $menu = AppMenuCollection::add('backend')
            ->addItems([
                AppMenuItem::make(__('menu.dashboard'), route('backend.index')),
            ]);

        Eventy::action('register_backend_menu', $menu);
    }

    private function registerFrontendMenu()
    {
        $menu = AppMenuCollection::add('frontend')
            ->addItems([
                AppMenuItem::make(__('Trang chủ'), route('frontend.index')),
                AppMenuItem::make('About', route('frontend.about'))
            ]);

        Eventy::action('register_frontend_menu', $menu);
    }
}
