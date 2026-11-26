<?php
namespace App\Modules\Menu\Types;

use App\Modules\BaiHoc\Models\HocPhan;

class MenuTypeHocPhan
{
    public static function getName()
    {
        return 'Học phần';
    }

    public static function hasList()
    {
        return true;
    }

    public static function getList()
    {
        $list = HocPhan::query()
            ->orderBy('name')
            ->get();

        return $list->map(function ($item) {
            return [
                'value' => $item->id,
                'label' => $item->name,
                'url' => static::getUrl($item->id),
            ];
        });
    }

    public static function getUrl($link)
    {
        $hocPhan = HocPhan::find($link);

        if (!$hocPhan) {
            return $link;
        }

        return route('frontend.bai_hoc.hoc_phan', ['item' => $hocPhan->slug]);
    }
}