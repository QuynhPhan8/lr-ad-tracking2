<?php
namespace App\Modules\Menu\Models;

use Illuminate\Support\Arr;

class AppMenuCollection
{
    public static array $menus = [];

    public static function add(string $name): AppMenu
    {
        return tap(new AppMenu($name), function ($menu) use ($name) {
            self::$menus[$name] = $menu;
        });
    }

    /**
     * Lấy app menu chưa xử lý
     *
     * @param string $name
     * @return ?AppMenu
     */
    public static function getRaw($name)
    {
        return Arr::get(self::$menus, $name);
    }

    /**
     * Lấy app menu đã sort và filter permissions
     *
     * @param string $name
     * @return ?AppMenu
     */
    public static function get($name)
    {
        $menu = self::$menus[$name] ?? null;
        if (!$menu) {
            return null;
        }

        $menu->filterPermission()
            ->sort()
            ->setActive();

        return $menu;
    }
}