<?php

namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class FilterWhereInSelect3
{
    public function __construct(
        public string $column,
        public mixed $value
    ) {}

    // select cho giá trị > 0
    public function __invoke(Builder $query)
    {
        $query->when($this->value !== null, function ($query) {
            if ((int) $this->value === 1) {
                $query->where($this->column, '>', 0);
            } else {
                $query->where($this->column, '=', 0);
            }
        });
    }
}
