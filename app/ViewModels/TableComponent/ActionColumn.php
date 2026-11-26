<?php

namespace App\ViewModels\TableComponent;

class ActionColumn extends Column
{
    public static function make(string $name = 'actions', ?string $label = null): Column
    {
        return new self($name, $label);
    }
}
