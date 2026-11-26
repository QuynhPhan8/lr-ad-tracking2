<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class FilterSearch
{
    public function __construct(
        public string|array $columns,
        public mixed $value
    ) { }

    public function __invoke(Builder $query)
    {
        $columns = Arr::wrap($this->columns);
        $query->when($this->value, function ($query, $value) use ($columns) {
            $query->whereAny($columns, 'like', "%{$value}%");
        });
    }
}