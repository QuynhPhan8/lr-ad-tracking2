<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class FilterWhereHas
{
    public function __construct(
        public string $relation,
        public mixed $value,
        public string $relatedColumn = 'id',
    ) { }

    public function __invoke(Builder $query)
    {
        $query->when($this->value, function ($query, $value) {
            $query->whereHas($this->relation, function ($query) use ($value) {
                $query->where($this->relatedColumn, $value);
            });
        });
    }
}