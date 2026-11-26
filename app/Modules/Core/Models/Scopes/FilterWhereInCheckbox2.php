<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class FilterWhereInCheckbox2
{
    public function __construct(
        public string $column,
        public mixed $value
    ) { }
        // checkbox lọc khi có value
    public function __invoke(Builder $query)
    {
        $query->when($this->value, function ($query, $value) {
            $value = $value ? 1 : 0;
            $query->where($this->column, $value);
        });
    }
}