<?php
namespace App\Modules\Core\Models\Transforms;

class AsSelectOptions
{
    public function __invoke($model)
    {
        return [
            'label' => $model->name,
            'value' => $model->id,
        ];
    }
}