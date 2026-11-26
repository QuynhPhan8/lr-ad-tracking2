<?php
namespace App\Modules\Menu\Types;

class MenuTypeTuan
{
    public static function getName()
    {
        return 'Tuần';
    }

    public static function hasList()
    {
        return true;
    }

    public static function getList()
    {
        $numberOfWeeks = config('yoga.number_of_weeks', 8);
        $weeks = collect(range(1, $numberOfWeeks));

        return $weeks->map(function ($week) {
            return [
                'value' => $week,
                'label' => "Tuần $week",
                'url' => static::getUrl($week),
            ];
        });
    }

    public static function getUrl($link)
    {
        return route('frontend.bai_hoc.week', ['week' => $link]);
    }
}