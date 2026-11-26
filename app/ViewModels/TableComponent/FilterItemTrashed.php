<?php

namespace App\ViewModels\TableComponent;

class FilterItemTrashed
{
    public static function make(): FilterItem
    {
        return FilterItem::make('select', 'trash')
            ->label(__('Tình trạng bản ghi'))
            ->options([
                [
                    'label' => __('general.option_placeholder', ["name" => __('Tình trạng bản ghi') ]),
                    'value' => '',
                ],
                [
                    'label' => __('Không bao gồm bản ghi đã xoá'),
                    'value' => null,
                ],
                [
                    'label' => __('Bao gồm bản ghi đã xoá'),
                    'value' => 'false',
                ],
                [
                    'label' => __('Chỉ bản ghi đã xoá'),
                    'value' => 'true',
                ],
            ]);
    }
}
