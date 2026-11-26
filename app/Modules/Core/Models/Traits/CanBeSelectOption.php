<?php
namespace App\Modules\Core\Models\Traits;

use App\Modules\Core\Models\ValueObjects\SelectOption;

trait CanBeSelectOption
{
    public function toOption()
    {
        return new SelectOption($this->name, $this->id);
    }
}