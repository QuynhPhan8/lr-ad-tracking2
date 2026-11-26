<?php
namespace App\Modules\ActionLog;

use App\Modules\ActionLog\Models\ActionLog;

class ModelLogMap
{
    public static array $modelMap = [];

    public static function registerModelMap(array $map)
    {
        static::$modelMap = static::$modelMap + $map;

        return static::$modelMap;
    }

    public static function getModel($name)
    {
        return static::$modelMap[$name] ?? ActionLog::class;
    }

    public static function toOptions()
    {
        return collect(static::$modelMap)->map(fn ($item, $key) => [
            'value' => $key,
            'label' => __('models.' . $key),
        ]);
    }
}