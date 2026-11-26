<?php
namespace App\Modules\Core\Models\Traits;

trait HasColor
{
    public static function bootHasColor()
    {
        static::saving(function ($model) {
            if (blank($model->color)) {
                $model->color = '#000';
            }
        });
    }

    public function toBadge()
    {
        return '<span class="badge" style="background-color:'.$this->color.';color:#fff">'.$this->name.'</span>';
    }
}