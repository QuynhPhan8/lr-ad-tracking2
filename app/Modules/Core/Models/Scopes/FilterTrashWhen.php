<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class FilterTrashWhen
{
    public function __construct(
        public ?bool $condition
    ) { }

    public function __invoke(Builder $query)
    {
        $query->when($this->condition, function ($query) {
            $query->onlyTrashed();
        });
    }
}