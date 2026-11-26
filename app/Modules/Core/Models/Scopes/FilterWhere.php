<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class FilterWhere
{
    public function __construct(
        public string $column,
        public mixed $value
    ) { }

    public function __invoke(Builder $query)
    {
        $query->when($this->value, function ($query, $value) {
            $query->where($this->column, $value);
        });
    }
}