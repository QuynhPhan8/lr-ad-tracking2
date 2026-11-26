<?php

namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class FilterWhereInSelect2
{
    public function __construct(
        public string $column,
        public mixed $value
    ) {}

    // select cho giá trị 1 0 của boolean
    public function __invoke(Builder $query)
    {
        $query->when($this->value !== null, function ($query) {
            $query->where($this->column, (int) $this->value);
        });
    }
}
