<?php
namespace App\Modules\Menu\Types;

class MenuTypeCustom
{
    public static function getName()
    {
        return 'Custom';
    }

    public static function hasList()
    {
        return false;
    }

    public static function getUrl($link)
    {
        return $link;
    }
}