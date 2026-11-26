<?php

use App\Modules\Menu\Helpers\MenuManager;
use App\Modules\Settings\Services\SettingService;

if (! function_exists('settings')) {
    function settings() {
        return app()->make(SettingService::class);
    }
}

if (! function_exists('menu_manager')) {
    function menu_manager() {
        return app()->make(MenuManager::class);
    }
}

if (! function_exists('trans_attributes')) {
    function trans_attributes($model) {
        $lines = __('attributes/' . $model);
        return is_array($lines) ? $lines : [];
    }
}