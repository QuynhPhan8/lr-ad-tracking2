<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class WithName
{
    /**
     * Scope query with() chỉ lấy id, name. Bảng liên quan phải có cột 'name'
     */
    public function __construct(
        public string|array $relation,
    ) { }

    public function __invoke(Builder $query)
    {
        $relation = Arr::wrap($this->relation);
        foreach ($relation as $rel) {
            $query->with("{$rel}:id,name");
        }
    }
}