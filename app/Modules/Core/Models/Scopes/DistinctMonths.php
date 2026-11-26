<?php

namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class DistinctMonths
{
    public function __construct(
        public string $column,
    ) {}

    public function __invoke(Builder $query)
    {
        $query->selectRaw("DISTINCT YEAR({$this->column}) as year, MONTH({$this->column}) as month")
            ->whereNotNull($this->column)
            ->orderBy($this->column, 'desc');
    }
}
