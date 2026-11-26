<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

class FilterWhereInCheckbox
{
    public function __construct(
        public string $column,
        public mixed $value
    ) { }
        // lọc khi không có value
    public function __invoke(Builder $query)
    {
        $query->when($this->value, function ($query, $value) {
            $value = $value ? 0 : 1;
            $query->where($this->column, $value);
        });
    }
}